<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class SupportTicketController extends Controller
{
    
    private function serviceCategories()
    {
        return [
            'booking' => 'Booking',
            'payment' => 'Payment',
            'puja' => 'Puja',
            'sanatan_event' => 'Sanatan Event',
            'ticket_booking' => 'Ticket Booking',
            'event_cancellation' => 'Event Cancellation',
            'payment_failed' => 'Payment Failed',
            'technical_issue' => 'Technical Issue',
            'other' => 'Other',
        ];
    }

    private function supportExecutives()
    {
        return User::query()->whereHas('roles', function ($query) {
            $query->where('name', 'Support Executive')
            ->where('guard_name', 'web');
        })->orderBy('id')->get();
    }

    private function referenceSources()
    {
        return [
            'ticket_bookings' => [
                'label' => 'Ticket Booking',
                'owner_column' => 'user_id',
            ],
            'sanatan_event_orders' => [
                'label' => 'Sanatan Event Order',
                'owner_column' => 'user_id',
            ],
            'puja_booking_payments' => [
                'label' => 'Puja Booking Payment',
                'owner_column' => 'user_id',
            ],
            'online_puja_orders' => [
                'label' => 'Online Puja Order',
                'owner_column' => 'customer_id',
            ],
        ];
    }

    private function getUserReferences()
    {
        $references = [];
        $userId = Auth::id();
        $generatedOrderIds = SupportTicket::whereNotNull('reference_id')->pluck('reference_id')->map(fn ($id) => (string) $id)->flip()->all();
        $seenOrderIds = [];
        foreach ($this->referenceSources() as $table => $source) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $source['owner_column']) || !Schema::hasColumn($table, 'razorpay_order_id')) {
                continue;
            }
            $records = DB::table($table)
                ->where($source['owner_column'], $userId)
                ->whereNotNull('razorpay_order_id')
                ->where('razorpay_order_id', '!=', '')
                ->select('id', 'razorpay_order_id')
                ->orderByDesc('id')
                ->get();
            foreach ($records as $record) {
                $orderId = trim((string) $record->razorpay_order_id);
                if ($orderId === '') {
                    continue;
                }
                if (isset($generatedOrderIds[$orderId])) {
                    continue;
                }
                if (isset($seenOrderIds[$orderId])) {
                    continue;
                }
                $seenOrderIds[$orderId] = true;
                $references[] = [
                    'key' => $table . ':' . $record->id,
                    'label' => $source['label'],
                    'id' => $record->id,
                    'razorpay_order_id' => $orderId,
                ];
            }
        }
        return $references;
    }
    
    
    public function index()
    {
        $user = Auth::user();
        // Base query with role-based filtering
        $query = SupportTicket::query();
        if ($user->hasRole('Customer')) {
            $query->where('created_by', $user->id);
        } elseif ($user->hasRole('Support Executive')) {
            $query->where('support_executive_id', $user->id);
        }
        $allowedStatuses = [
            'open',
            'in_progress',
            'closed',
            'resolved',
            'cancelled',
        ];
        $statusCounts = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $status = request('status', 'open');
        if (!in_array($status, $allowedStatuses)) {
            $status = 'open';
        }
        $tickets = (clone $query)
            ->with(['creator','supportExecutive',])
            ->where('status', $status)
            ->latest()
            ->get();
        return view('admin.support-tickets.index', [
            'tickets' => $tickets,
            'serviceCategories' => $this->serviceCategories(),
            'supportExecutives' => $this->supportExecutives(),
            'selectedStatus' => $status,
            'statusCounts' => $statusCounts,
        ]);
    }
    public function create()
    {
        return view('admin.support-tickets.create', [
            'serviceCategories' => $this->serviceCategories(),
            'references' => $this->getUserReferences(),
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_category' => [
                'required',
                Rule::in(array_keys($this->serviceCategories())),
            ],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'urgent']),
            ],
            'reference_key' => ['nullable','string','max:255',],
            'subject' => ['required','string','max:255',],
            'remark' => ['required','string',],
            'attachment' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:5120',],
        ]);
        $userId = Auth::id();
        $referenceId = null;
        $attachmentPath = null;
        if (!empty($validated['reference_key'])) {
            $parts = explode(':', $validated['reference_key'], 2);
            if (count($parts) !== 2 || !ctype_digit($parts[1])) {
                return back()->withInput()->withErrors([
                    'reference_key' => 'Invalid Order Number selected.',
                ]);
            }
            [$table, $recordId] = $parts;
            $sources = $this->referenceSources();
            if (!isset($sources[$table]) ||  !Schema::hasTable($table)) {
                return back()->withInput()->withErrors([
                    'reference_key' => 'Invalid Order Number selected.',
                ]);
            }
            $source = $sources[$table];
            $referenceRecord = DB::table($table)
                ->where('id', (int) $recordId)
                ->where($source['owner_column'], $userId)
                ->whereNotNull('razorpay_order_id')
                ->where('razorpay_order_id', '!=', '')
                ->first();
            if (!$referenceRecord) {
                return back()->withInput()
                    ->withErrors([
                        'reference_key' => 'Selected Order Number was not found.',
                    ]);
            }
            $referenceId = trim(
                (string) $referenceRecord->razorpay_order_id
            );
            if (SupportTicket::where('reference_id', $referenceId)->exists()) {
                return back()->withInput()
                    ->withErrors([
                        'reference_key' =>
                        'A support ticket has already been generated for this Order ID.',
                    ]);
            }
        }
        try {
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('support-attachments', 'public');
            }
            $validatedReferenceKey = $validated['reference_key'] ?? null;
                $ticket = DB::transaction(function () use ($validated,$userId,$referenceId,$attachmentPath,$validatedReferenceKey) {
                if ($validatedReferenceKey && $referenceId !== null) {
                    [$table, $recordId] = explode(
                        ':',
                        $validatedReferenceKey,
                        2
                    );
                    $source = $this->referenceSources()[$table];
                    $lockedRecord = DB::table($table)
                        ->where('id', (int) $recordId)
                        ->where($source['owner_column'], $userId)
                        ->lockForUpdate()
                        ->first();
                    if (!$lockedRecord) {
                        throw new RuntimeException(
                            'Selected Order Number was not found.'
                        );
                    }
                    if ((string) $lockedRecord->razorpay_order_id !==(string) $referenceId) {
                        throw new RuntimeException(
                            'The selected Order ID has changed. Please try again.'
                        );
                    }
                    if (SupportTicket::where('reference_id',$referenceId)->exists()) {
                        throw new RuntimeException(
                            'A support ticket has already been generated for this Order ID.'
                        );
                    }
                }
                $executives = $this->supportExecutives();
                $supportExecutiveId = null;
                if ($executives->isNotEmpty()) {
                    $lastTicket = SupportTicket::whereNotNull('support_executive_id')->latest('id')->first();
                    $lastExecutiveId = $lastTicket ? $lastTicket->support_executive_id : null;
                    $nextExecutive = null;
                    if ($lastExecutiveId) {
                        $nextExecutive = $executives->first(fn ($executive) =>$executive->id > $lastExecutiveId);
                    }
                    if (!$nextExecutive) {
                        $nextExecutive = $executives->first();
                    }
                    $supportExecutiveId = $nextExecutive->id;
                }
                do {
                    $ticketNumber = 'AST-' . strtoupper(
                        Str::random(8)
                    );
                } while (
                    SupportTicket::where(
                        'ticket_number',
                        $ticketNumber
                    )->exists()
                );
                $ticket = new SupportTicket();
                $ticket->ticket_number = $ticketNumber;
                $ticket->priority = $validated['priority'];
                $ticket->service_category = $validated['service_category'];
                $ticket->reference_id = $referenceId;
                $ticket->subject = $validated['subject'];
                $ticket->remark = $validated['remark'];
                $ticket->attachment = $attachmentPath;
                $ticket->support_executive_id = $supportExecutiveId;
                $ticket->status = 'open';
                $ticket->created_by = $userId;
                $ticket->save();
                return $ticket;
            });
            return redirect()
                ->route('support-tickets.index')
                ->with('success','Support ticket generated successfully. Ticket Number: '. $ticket->ticket_number);
        } catch (Throwable $e) {
            Log::error('Support Ticket Generation Failed', [
                'user_id' => $userId,
                'reference_id' => $referenceId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }
            return back()->withInput()->with('error',$e instanceof RuntimeException ? $e->getMessage()
                : 'Something went wrong while generating the support ticket. Please check the Laravel log for details.'
            );
        }
    }
    
    public function show($support_ticket)
    {
        $user = Auth::user();
        $ticket = SupportTicket::with(['creator','supportExecutive',])->findOrFail($support_ticket);
        if ($user->hasRole('Customer')) {
            abort_if($ticket->created_by != $user->id,403,
                'You are not authorized to view this ticket.'
            );
        }
        elseif ($user->hasRole('Support Executive')) {
            abort_if($ticket->support_executive_id != $user->id,403,
                'You are not authorized to view this ticket.'
            );
        }
        return view('admin.support-tickets.show', [
            'ticket' => $ticket,
            'serviceCategories' => $this->serviceCategories(),
        ]);
    }
    
    public function trackticket($ticketnumber)
    {
        $user = Auth::user();
        $ticket = SupportTicket::with(['creator','supportExecutive','replies.user',])->where('ticket_number', $ticketnumber)->firstOrFail();
        if ($user->hasRole('Customer')) {
            abort_if($ticket->created_by != $user->id, 403,
                'You are not authorized to view this ticket.'
            );
        } elseif ($user->hasRole('Support Executive')) {
            abort_if($ticket->support_executive_id != $user->id,403,
                'You are not authorized to view this ticket.'
            );
        }
        $serviceCategories = $this->serviceCategories();
        return view('admin.support-tickets.tracknumber', compact('ticket','serviceCategories'));
    }
    
    public function trackReply(Request $request, $ticketnumber)
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('ticket_number', $ticketnumber)->firstOrFail();
        $isCustomer = $user->hasRole('Customer')  && (int) $ticket->created_by === (int) $user->id;
        $isExecutive = $user->hasRole('Support Executive')  && (int) $ticket->support_executive_id === (int) $user->id;
        abort_unless($isCustomer || $isExecutive, 403, 'Unauthorized access.');
        $rules = [
            'remark' => 'required|string|max:10000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip|max:10240',
        ];
        if ($isExecutive) {
            $rules['status'] = 'nullable|in:open,in_progress,resolved,closed,cancelled';
        }
        $validated = $request->validate($rules);
        if ($isCustomer && in_array($ticket->status, ['closed', 'cancelled'], true)) {
            return back()->withErrors([
                'remark' => 'This ticket is closed and can no longer receive replies.',
            ])->withInput();
        }
        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store(
                'support-ticket-replies',
                'public'
            );
        }
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($ticket,$user,$validated,$isExecutive,$attachmentPath,$attachmentName) {
                $ticket = SupportTicket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();
                if ($isExecutive) {
                    if (!empty($validated['status'])) {
                        $ticket->status = $validated['status'];
                        $ticket->updated_by = $user->id;
                        $ticket->save();
                    }
                } elseif ($ticket->status === 'resolved') {
                    $ticket->status = 'open';
                    $ticket->updated_by = $user->id;
                    $ticket->save();
                }
                SupportTicketReply::create([
                    'support_ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'remark' => $validated['remark'],
                    'status' => $ticket->status,
                    'attachment' => $attachmentPath,
                    'attachment_name' => $attachmentName,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);
            });
        } catch (\Throwable $e) {
            if ($attachmentPath) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($attachmentPath);
            }
            throw $e;
        }
        return redirect()->route('track-ticket.tracknumber', $ticket->ticket_number)->with('success', 'Your message has been submitted successfully.');
    }
}