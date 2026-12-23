<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnlinePujaOrder;
use App\Models\TicketBooking;
use App\Models\PujaBooking;
use App\Models\GetHelp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GetHelpController extends Controller
{
    private function generateTicketNumber(): string
    {
        $year = now()->format('Y');
        $prefix = 'AS-TKT-' . $year . '-';
        $lastTicket = GetHelp::where('ticket_number','LIKE',$prefix . '%')
            ->orderByDesc('id')
            ->value('ticket_number');
        $nextNumber = $lastTicket? ((int) substr($lastTicket, -5)) + 1: 1;
        return $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    private function getNextSupportExecutive(): ?int
    {
        $executives = User::whereHas('roles', function ($query) {
            $query->where('name', 'Support Executive')
                ->where('guard_name', 'web');
        })
            ->orderBy('id')
            ->pluck('id');
        if ($executives->isEmpty()) {
            return null;
        }
        $lastAssignedId = GetHelp::whereNotNull('assigned_to')->orderByDesc('id')->value('assigned_to');
        return $executives->first(fn ($id) => $id > ($lastAssignedId ?? 0)) ?? $executives->first();
    }

    private function storeAttachment(Request $request): ?string
    {
        if (!$request->hasFile('attachment')) {
            return null;
        }
        return $request->file('attachment')->store('get-help-attachments','public');
    }

    private function deleteAttachment(?string $attachment): void
    {
        if ($attachment) {
            Storage::disk('public')->delete($attachment);
        }
    }

    private function validationRules(array $categories): array
    {
        return [
            'help_category' => [
                'required',
                Rule::in($categories),
            ],
            'subject' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
                'max:5000',
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:5120',
            ],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'help_category.required' => 'Please select a help category.',
            'help_category.in' => 'Please select a valid help category.',
            'subject.required' => 'Please enter the subject.',
            'description.required' => 'Please describe your issue.',
            'attachment.file' =>'Please upload a valid file.',
            'attachment.mimes' => 'Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.',
            'attachment.max' =>'Attachment size cannot exceed 5 MB.',
        ];
    }

    private function isAdmin($user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin']);
    }
    private function isSupportExecutive($user): bool
    {
        return $user->hasRole('Support Executive');
    }
    private function isCustomer($user): bool
    {
        return $user->hasRole('Customer');
    }

    private function authorizeGetHelpBooking(
        $booking, string $bookingColumn,
        $user,array $customerIds = [],
        $bookingReference = null): void {
        if ($this->isAdmin($user)) {
            return;
        }
        if ($this->isSupportExecutive($user)) {
            $reference = $bookingReference ?? $booking->id;
            $assigned = GetHelp::where($bookingColumn, $reference)
                ->where('assigned_to', $user->id)->exists();
            abort_if(!$assigned, 403,'This Get Help request is not assigned to you.'
            );
            return;
        }
        if ($this->isCustomer($user)) {
            $customerIds = array_filter(
                $customerIds,fn ($id) => $id !== null
            );
            $customerIds = array_map('strval', $customerIds);

            abort_if(!in_array((string) $user->id, $customerIds, true),
                403,
                'You cannot access this booking.'
            );
            return;
        }
        abort(403, 'You do not have permission to access this booking.');
    }

    private function visibleHelpRequests($query, $user)
    {
        if ($this->isSupportExecutive($user)) {
            $query->where('assigned_to', $user->id);
        } elseif ($this->isCustomer($user)) {
            $query->where('created_by', $user->id);
        } elseif (!$this->isAdmin($user)) {
            abort(403, 'You do not have permission to view these requests.');
        }
        return $query;
    }

    private function createHelpRequest(
        array $data, string $bookingColumn,
        $bookingId,
        $user,
        ?string $attachment = null
    ): GetHelp {
        return GetHelp::create([
            'ticket_number' => $this->generateTicketNumber(),
            'online_order_id' => $bookingColumn === 'online_order_id' ? $bookingId : null,
            'sanatan_event_order_id' => $bookingColumn === 'sanatan_event_order_id' ? $bookingId : null,
            'ticket_booking_order_id' => $bookingColumn === 'ticket_booking_order_id' ? $bookingId : null,
            'puja_booking_order_id' => $bookingColumn === 'puja_booking_order_id' ? $bookingId : null,
            'customer_id' => $user->id,
            'help_category' => $data['help_category'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'attachment' => $attachment,
            'status' => 'open',
            'priority' => 'medium',
            'assigned_to' => $this->getNextSupportExecutive(),
            'admin_remark' => null,
            'resolved_at' => null,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
    }
    private function existingTicketResponse($help, string $route, $bookingId)
    {
        return redirect()
            ->route($route, $bookingId)
            ->with('error','A Get Help request already exists for this booking. Ticket Number: '. $help->ticket_number);
    }

    private function successMessage(
        GetHelp $help,
        string $prefix = 'Your Get Help request'
    ): string {
        $message = $prefix
            . ' has been submitted successfully. Ticket Number: '
            . $help->ticket_number;

        $message .= $help->assigned_to
            ? ' Your request has been assigned to our Support Executive.'
            : ' Our support team will be assigned shortly.';
        return $message;
    }
    private function helpRequests(string $column, $bookingId, $user)
    {
        $query = GetHelp::with([
            'supportExecutive',
            'customer',
            'replies.user',
        ])->where($column, $bookingId);
        return $this->visibleHelpRequests($query, $user)
            ->latest('id')
            ->get();
    }

    public function index($id)
    {
        return $this->getHelp($id);
    }

    public function getHelp($id)
    {
        $user = Auth::user();
        abort_if(!$user, 403);
        $booking = OnlinePujaOrder::with([
            'puja',
            'package',
        ])->where('id', $id)->firstOrFail();
        $this->authorizeGetHelpBooking(
            $booking,'online_order_id',$user,
            [
                $booking->customer_id,
                $booking->created_by,
            ]
        );
        $helpRequests = $this->helpRequests(
            'online_order_id',
            $booking->id,
            $user
        );
        $existingHelp = $helpRequests->first();
        $hasExistingHelp = $existingHelp !== null;
        // Retrieve the existing escalation record.
        $existingEscalation = null;
        if ($existingHelp) {
            $existingEscalation = \App\Models\GetHelpEscalation::where(
                'get_help_id',
                $existingHelp->id
            )->latest('id')->first();
        }
        // Check forwarding status.
        $isAlreadyForwarded = $existingEscalation !== null;
        return view('admin.my-online-pujabooking.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp',
                'isAlreadyForwarded',
                'existingEscalation'
            )
        );
    }

    public function store(Request $request, $id)
    {
        $user = Auth::user();
        abort_if(!$user || !$this->isCustomer($user), 403);
        $booking = OnlinePujaOrder::where('id', $id)
            ->where(function ($query) use ($user) {
                $query->where('customer_id', $user->id)
                    ->orWhere('created_by', $user->id);
            })
            ->firstOrFail();
        $validated = $request->validate(
            $this->validationRules([
                'reschedule',
                'cancellation',
                'online_puja',
                'darshan_ticket',
                'payment_refund',
                'other',
            ]),
            $this->validationMessages()
        );
        $attachment = $this->storeAttachment($request);
        try {
            $result = DB::transaction(function () use (
                $booking,
                $user,
                $validated,
                $attachment
            ) {
                OnlinePujaOrder::where('id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $existing = GetHelp::where(
                    'online_order_id',
                    $booking->id
                )->lockForUpdate()->first();
                if ($existing) {
                    return ['existing' => $existing];
                }
                return [
                    'help' => $this->createHelpRequest(
                        $validated,
                        'online_order_id',
                        $booking->id,
                        $user,
                        $attachment
                    ),
                ];
            }, 3);
        } catch (\Throwable $e) {
            $this->deleteAttachment($attachment);
            throw $e;
        }
        if (isset($result['existing'])) {
            $this->deleteAttachment($attachment);
            return $this->existingTicketResponse(
                $result['existing'],
                'my-online-pujabooking.get-help',
                $booking->id
            );
        }
        return redirect()
            ->route('my-online-pujabooking.get-help', $booking->id)
            ->with('success', $this->successMessage($result['help']));
    }
   
public function sanatanEventIndex($id)
{
    $user = Auth::user();
    abort_if(!$user, 403);
    $booking = DB::table('sanatan_event_orders as bookings')
        ->join(
            'sanatans as events',
            'events.id',
            '=',
            'bookings.sanatan_id'
        )
        ->leftJoin(
            'users as customers',
            'customers.id',
            '=',
            'bookings.user_id'
        )
        ->where('bookings.id', $id)
        ->select(
            'bookings.*',
            'events.name as event_name',
            'events.description as event_description',
            'customers.name as customer_name',
            'customers.email as customer_email',
            'customers.phone as customer_phone'
        )
        ->first();
    abort_if(!$booking, 404, 'Booking not found.');
    $this->authorizeGetHelpBooking(
        $booking,
        'sanatan_event_order_id',
        $user,
        [$booking->user_id,]
    );
    $helpRequests = $this->helpRequests(
        'sanatan_event_order_id',
        $booking->id,
        $user
    );
    $existingHelp = $helpRequests->first();
    $hasExistingHelp = $existingHelp !== null;
    $escalations = collect();
    foreach ($helpRequests as $help) {
        $escalation = \App\Models\GetHelpEscalation::where(
            'get_help_id',
            $help->id
        )
        ->latest('id')
        ->first();
        if ($escalation) {
            $escalations->put($help->id, $escalation);
        }
    }
    $existingEscalation = $existingHelp
        ? $escalations->get($existingHelp->id)
        : null;
    $isAlreadyForwarded = $existingEscalation !== null;
    return view('admin.sanatanevents.bookings.get-help',
        compact(
            'booking',
            'helpRequests',
            'existingHelp',
            'hasExistingHelp',
            'isAlreadyForwarded',
            'existingEscalation',
            'escalations'
        )
    );
}

    public function sanatanEventStore(Request $request, $id)
    {
        $user = Auth::user();
        abort_if(!$user || !$this->isCustomer($user), 403);
        $booking = DB::table('sanatan_event_orders')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        abort_if(!$booking, 404, 'Sanatan Event booking not found.');
        $validated = $request->validate(
            $this->validationRules([
                'reschedule',
                'cancellation',
                'online_puja',
                'darshan_ticket',
                'payment_refund',
                'other',
            ]),
            $this->validationMessages()
        );
        $attachment = $this->storeAttachment($request);
        try {
            $result = DB::transaction(function () use (
                $booking,
                $user,
                $validated,
                $attachment
            ) {
                DB::table('sanatan_event_orders')
                    ->where('id', $booking->id)
                    ->lockForUpdate()
                    ->first();
                $existing = GetHelp::where(
                    'sanatan_event_order_id',
                    $booking->id
                )->lockForUpdate()->first();
                if ($existing) {
                    return ['existing' => $existing];
                }
                return [
                    'help' => $this->createHelpRequest(
                        $validated,
                        'sanatan_event_order_id',
                        $booking->id,
                        $user,
                        $attachment
                    ),
                ];
            }, 3);
        } catch (\Throwable $e) {
            $this->deleteAttachment($attachment);
            throw $e;
        }
        if (isset($result['existing'])) {
            $this->deleteAttachment($attachment);
            return $this->existingTicketResponse(
                $result['existing'],
                'customer.sanatan-event-bookings.get-help',
                $booking->id
            );
        }
        return redirect()
            ->route('customer.sanatan-event-bookings.get-help',$booking->id)
            ->with('success',
                $this->successMessage(
                    $result['help'],
                    'Your Sanatan Event Get Help request'
                )
            );
    }

    public function ticketBookingIndex($orderId)
    {
        $user = Auth::user();
        abort_if(!$user, 403);
        $booking = TicketBooking::where(
            'razorpay_order_id',
            $orderId
        )->firstOrFail();
        $this->authorizeGetHelpBooking(
            $booking,
            'ticket_booking_order_id',
            $user,
            [$booking->user_id],
            $orderId
        );
        $helpRequests = $this->helpRequests(
            'ticket_booking_order_id',
            $orderId,
            $user
        );
        $existingHelp = $helpRequests->first();
        $hasExistingHelp = $existingHelp !== null;
        $escalations = \App\Models\GetHelpEscalation::whereIn(
            'get_help_id',
            $helpRequests->pluck('id')
        )
        ->latest('id')
        ->get()
        ->keyBy('get_help_id');
        return view('admin.ticket-booking.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp',
                'escalations'
            )
        );
    }

    public function ticketBookingStore(Request $request, $orderId)
    {
        $user = Auth::user();
        abort_if(!$user || !$this->isCustomer($user), 403);
        $booking = TicketBooking::where(
            'razorpay_order_id',
            $orderId
        )
            ->where('user_id', $user->id)
            ->firstOrFail();
        $validated = $request->validate(
            $this->validationRules([
                'Booking Related',
                'Payment Related',
                'Darshan Ticket',
                'Cancellation',
                'Payment Refund',
                'Other',
            ]),
            $this->validationMessages()
        );
        $attachment = $this->storeAttachment($request);
        try {
            $result = DB::transaction(function () use (
                $booking,
                $user,
                $validated,
                $attachment,
                $orderId
            ) {
                TicketBooking::where(
                    'razorpay_order_id',
                    $orderId
                )
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $existing = GetHelp::where(
                    'ticket_booking_order_id',
                    $orderId
                )->lockForUpdate()->first();
                if ($existing) {
                    return ['existing' => $existing];
                }
                return [
                    'help' => $this->createHelpRequest(
                        $validated,
                        'ticket_booking_order_id',
                        $orderId,
                        $user,
                        $attachment
                    ),
                ];
            }, 3);
        } catch (\Throwable $e) {
            $this->deleteAttachment($attachment);
            throw $e;
        }
        if (isset($result['existing'])) {
            $this->deleteAttachment($attachment);
            return $this->existingTicketResponse(
                $result['existing'],
                'admin.my-tickit-booking.get-help',
                $orderId
            );
        }
        return redirect()
            ->route('admin.my-tickit-booking.get-help', $orderId)
            ->with(
                'success',
                $this->successMessage(
                    $result['help'],
                    'Your Ticket Booking Get Help request'
                )
            );
    }

    public function pujaBookingIndex($id)
    {
        $user = Auth::user();
        abort_if(!$user, 403);

        $booking = PujaBooking::with([
            'user',
            'temple',
            'deity',
            'puja',
            'pujaPackage',
            'pandit',
        ])
            ->where('id', $id)
            ->firstOrFail();

        $this->authorizeGetHelpBooking(
            $booking,
            'puja_booking_order_id',
            $user,
            [$booking->user_id]
        );

        $helpRequests = $this->helpRequests(
            'puja_booking_order_id',
            (string) $booking->id,
            $user
        );

        $existingHelp = $helpRequests->first();
        $hasExistingHelp = $existingHelp !== null;

        $escalations = \App\Models\GetHelpEscalation::whereIn(
            'get_help_id',
            $helpRequests->pluck('id')
        )
            ->latest('id')
            ->get()
            ->keyBy('get_help_id');
        return view(
            'admin.puja-bookings.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp',
                'escalations'
            )
        );
    }


    public function pujaBookingStore(Request $request, $id)
    {
        $user = Auth::user();
        abort_if(!$user || !$this->isCustomer($user), 403);
        $booking = PujaBooking::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        $validated = $request->validate(
            $this->validationRules([
                'booking_related',
                'payment_related',
                'puja_details',
                'pandit_related',
                'reschedule',
                'cancellation',
                'payment_refund',
                'other',
            ]),
            $this->validationMessages()
        );
        $attachment = $this->storeAttachment($request);
        try {
            $result = DB::transaction(function () use (
                $booking,
                $user,
                $validated,
                $attachment
            ) {
                PujaBooking::where('id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $existing = GetHelp::where(
                    'puja_booking_order_id',
                    (string) $booking->id
                )->lockForUpdate()->first();
                if ($existing) {
                    return ['existing' => $existing];
                }
                return [
                    'help' => $this->createHelpRequest(
                        $validated,
                        'puja_booking_order_id',
                        (string) $booking->id,
                        $user,
                        $attachment
                    ),
                ];
            }, 3);
        } catch (\Throwable $e) {
            $this->deleteAttachment($attachment);
            throw $e;
        }
        if (isset($result['existing'])) {
            $this->deleteAttachment($attachment);
            return $this->existingTicketResponse(
                $result['existing'],
                'booking-puja-order.get-help',
                $booking->id
            );
        }
        return redirect()
            ->route('booking-puja-order.get-help', $booking->id)
            ->with(
                'success',
                $this->successMessage(
                    $result['help'],
                    'Your Puja Booking Get Help request'
                )
            );
    }
}