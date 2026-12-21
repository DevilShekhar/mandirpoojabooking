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
    /*
    |--------------------------------------------------------------------------
    | COMMON HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Generate ticket number.
     * Format: AS-TKT-2026-00001
     */
    private function generateTicketNumber()
    {
        $year = now()->format('Y');
        $prefix = 'AS-TKT-' . $year . '-';

        $lastTicket = GetHelp::where(
            'ticket_number',
            'LIKE',
            $prefix . '%'
        )
            ->orderByDesc('id')
            ->lockForUpdate()
            ->value('ticket_number');

        $nextNumber = $lastTicket
            ? ((int) substr($lastTicket, -5)) + 1
            : 1;

        return $prefix . str_pad(
            $nextNumber,
            5,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Round-robin Support Executive assignment.
     */
    private function getNextSupportExecutive()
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

        $lastAssignedId = GetHelp::whereNotNull('assigned_to')
            ->orderByDesc('id')
            ->value('assigned_to');

        return $executives->first(
            fn ($id) => $id > ($lastAssignedId ?? 0)
        ) ?? $executives->first();
    }

    /**
     * Store attachment.
     */
    private function storeAttachment(Request $request)
    {
        if (!$request->hasFile('attachment')) {
            return null;
        }

        return $request->file('attachment')->store(
            'get-help-attachments',
            'public'
        );
    }

    /**
     * Delete attachment.
     */
    private function deleteAttachment($attachment)
    {
        if ($attachment) {
            Storage::disk('public')->delete($attachment);
        }
    }

    /**
     * Validation rules.
     */
    private function validationRules(array $categories)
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

    /**
     * Validation messages.
     */
    private function validationMessages()
    {
        return [
            'help_category.required' => 'Please select a help category.',
            'help_category.in' => 'Please select a valid help category.',
            'subject.required' => 'Please enter the subject.',
            'description.required' => 'Please describe your issue.',
            'attachment.file' => 'Please upload a valid file.',
            'attachment.mimes' => 'Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.',
            'attachment.max' => 'Attachment size cannot exceed 5 MB.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS
    |--------------------------------------------------------------------------
    */

    private function isAdmin($user)
    {
        return $user->hasRole('Admin')
            || $user->hasRole('Super Admin');
    }

    private function isSupportExecutive($user)
    {
        return $user->hasRole('Support Executive');
    }

    private function isCustomer($user)
    {
        return $user->hasRole('Customer');
    }

    /*
    |--------------------------------------------------------------------------
    | BOOKING AUTHORIZATION
    |--------------------------------------------------------------------------
    |
    | Customer:
    | Own booking only.
    |
    | Support Executive:
    | Assigned Get Help request only.
    |
    | Admin / Super Admin:
    | All bookings.
    |
    | IMPORTANT:
    | Darshan Ticket uses Razorpay order ID in gethelp.ticket_booking_order_id.
    | Other booking types use their database booking IDs.
    |--------------------------------------------------------------------------
    */

    private function authorizeGetHelpBooking(
        $booking,
        string $bookingColumn,
        $user,
        array $customerIds = [],
        $bookingReference = null
    ) {
        // Admin and Super Admin can access everything.
        if ($this->isAdmin($user)) {
            return;
        }

        // Support Executive can access assigned requests only.
        if ($this->isSupportExecutive($user)) {

            // Use Razorpay order ID for Darshan Ticket.
            // Use booking primary key for other bookings.
            $reference = $bookingReference ?? $booking->id;

            $assigned = GetHelp::where(
                $bookingColumn,
                $reference
            )
                ->where('assigned_to', $user->id)
                ->exists();

            abort_if(
                !$assigned,
                403,
                'This Get Help request is not assigned to you.'
            );

            return;
        }

        // Customer can access their own booking only.
        if ($this->isCustomer($user)) {

            $customerIds = array_filter(
                $customerIds,
                fn ($id) => $id !== null
            );

            abort_if(
                !in_array($user->id, $customerIds),
                403,
                'You cannot access this booking.'
            );

            return;
        }

        abort(
            403,
            'You do not have permission to access this booking.'
        );
    }

    /**
     * Filter Get Help requests according to logged-in role.
     */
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

    /*
    |--------------------------------------------------------------------------
    | CREATE GET HELP REQUEST
    |--------------------------------------------------------------------------
    */

    private function createHelpRequest(
        array $data,
        string $bookingColumn,
        $bookingId,
        $user,
        $attachment = null
    ) {
        return GetHelp::create([

            'ticket_number' => $this->generateTicketNumber(),

            'online_order_id' => $bookingColumn === 'online_order_id'
                ? $bookingId : null,

            'sanatan_event_order_id' => $bookingColumn === 'sanatan_event_order_id'
                ? $bookingId : null,

            'ticket_booking_order_id' => $bookingColumn === 'ticket_booking_order_id'
                ? $bookingId : null,

            'puja_booking_order_id' => $bookingColumn === 'puja_booking_order_id'
                ? $bookingId : null,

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

    /**
     * Existing ticket response.
     */
    private function existingTicketResponse(
        $help,
        $route,
        $bookingId
    ) {
        return redirect()
            ->route($route, $bookingId)
            ->with(
                'error',
                'A Get Help request already exists for this booking. Ticket Number: '
                . $help->ticket_number
            );
    }

    /**
     * Success message.
     */
    private function successMessage(
        $help,
        $prefix = 'Your Get Help request'
    ) {
        $message = $prefix
            . ' has been submitted successfully. Ticket Number: '
            . $help->ticket_number;

        $message .= $help->assigned_to
            ? ' Your request has been assigned to our Support Executive.'
            : ' Our support team will be assigned shortly.';

        return $message;
    }

    /*
    |--------------------------------------------------------------------------
    | 1. ONLINE PUJA BOOKING
    |--------------------------------------------------------------------------
    */

    public function index($id)
    {
        return $this->getHelp($id);
    }

    /**
     * Display Online Puja Get Help.
     */
    public function getHelp($id)
    {
        $user = Auth::user();

        abort_if(!$user, 403);

        $booking = OnlinePujaOrder::with([
            'puja',
            'package',
        ])
            ->where('id', $id)
            ->firstOrFail();

        $this->authorizeGetHelpBooking(
            $booking,
            'online_order_id',
            $user,
            [
                $booking->customer_id,
                $booking->created_by,
            ]
        );

        $helpRequests = $this->visibleHelpRequests(
            GetHelp::with([
                'supportExecutive',
                'customer',
            ])->where('online_order_id', $booking->id),
            $user
        )
            ->latest('id')
            ->get();

        $existingHelp = $helpRequests->first();

        $hasExistingHelp = $existingHelp !== null;

        return view(
            'admin.my-online-pujabooking.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp'
            )
        );
    }

    /**
     * Customer submits Online Puja Get Help.
     */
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
                )
                    ->lockForUpdate()
                    ->first();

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
            ->route(
                'my-online-pujabooking.get-help',
                $booking->id
            )
            ->with(
                'success',
                $this->successMessage($result['help'])
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. SANATAN EVENT BOOKING
    |--------------------------------------------------------------------------
    */

    /**
     * Display Sanatan Event Get Help.
     */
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
            [$booking->user_id]
        );

        $helpRequests = $this->visibleHelpRequests(
            GetHelp::with([
                'supportExecutive',
                'customer',
            ])->where(
                'sanatan_event_order_id',
                $booking->id
            ),
            $user
        )
            ->latest('id')
            ->get();

        $existingHelp = $helpRequests->first();

        $hasExistingHelp = $existingHelp !== null;

        return view(
            'admin.sanatanevents.bookings.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp'
            )
        );
    }

    /**
     * Customer submits Sanatan Event Get Help.
     */
    public function sanatanEventStore(Request $request, $id)
    {
        $user = Auth::user();

        abort_if(!$user || !$this->isCustomer($user), 403);

        $booking = DB::table('sanatan_event_orders')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        abort_if(!$booking, 404);

        $validated = $request->validate(
            $this->validationRules([
                'Booking Related',
                'Payment Related',
                'Event Details',
                'Cancellation',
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
                $attachment
            ) {

                DB::table('sanatan_event_orders')
                    ->where('id', $booking->id)
                    ->lockForUpdate()
                    ->first();

                $existing = GetHelp::where(
                    'sanatan_event_order_id',
                    $booking->id
                )
                    ->lockForUpdate()
                    ->first();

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
            ->route(
                'customer.sanatan-event-bookings.get-help',
                $booking->id
            )
            ->with(
                'success',
                $this->successMessage(
                    $result['help'],
                    'Your Sanatan Event Get Help request'
                )
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. DARSHAN / TICKET BOOKING
    |--------------------------------------------------------------------------
    */

    /**
     * Display Darshan Ticket Get Help.
     *
     * IMPORTANT:
     * $orderId is a Razorpay order ID.
     * gethelp.ticket_booking_order_id also stores Razorpay order ID.
     */
    public function ticketBookingIndex($orderId)
    {
        $user = Auth::user();

        abort_if(!$user, 403);

        $booking = TicketBooking::where(
            'razorpay_order_id',
            $orderId
        )->firstOrFail();

        // FIX: Pass $orderId as booking reference.
        // Do not use $booking->id here.
        $this->authorizeGetHelpBooking(
            $booking,
            'ticket_booking_order_id',
            $user,
            [$booking->user_id],
            $orderId
        );

        $helpRequests = $this->visibleHelpRequests(
            GetHelp::with([
                'supportExecutive',
                'customer',
            ])->where(
                'ticket_booking_order_id',
                $orderId
            ),
            $user
        )
            ->latest('id')
            ->get();

        $existingHelp = $helpRequests->first();

        $hasExistingHelp = $existingHelp !== null;

        return view(
            'admin.ticket-booking.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp'
            )
        );
    }

    /**
     * Customer submits Darshan Ticket Get Help.
     */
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
                )
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    return ['existing' => $existing];
                }

                // Store Razorpay order ID, NOT numeric booking ID.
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
            ->route(
                'admin.my-tickit-booking.get-help',
                $orderId
            )
            ->with(
                'success',
                $this->successMessage(
                    $result['help'],
                    'Your Ticket Booking Get Help request'
                )
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. REGULAR / MANDIR PUJA BOOKING
    |--------------------------------------------------------------------------
    */

    /**
     * Display Mandir Puja Get Help.
     */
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

        $helpRequests = $this->visibleHelpRequests(
            GetHelp::with([
                'supportExecutive',
                'customer',
            ])->where(
                'puja_booking_order_id',
                (string) $booking->id
            ),
            $user
        )
            ->latest('id')
            ->get();

        $existingHelp = $helpRequests->first();

        $hasExistingHelp = $existingHelp !== null;

        return view(
            'admin.puja-bookings.get-help',
            compact(
                'booking',
                'helpRequests',
                'existingHelp',
                'hasExistingHelp'
            )
        );
    }

    /**
     * Customer submits Mandir Puja Get Help.
     */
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
                )
                    ->lockForUpdate()
                    ->first();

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
            ->route(
                'booking-puja-order.get-help',
                $booking->id
            )
            ->with(
                'success',
                $this->successMessage(
                    $result['help'],
                    'Your Puja Booking Get Help request'
                )
            );
    }
}