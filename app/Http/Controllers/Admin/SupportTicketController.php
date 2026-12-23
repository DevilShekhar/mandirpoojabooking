<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GetHelp;
use App\Models\SupportTicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SupportTicketController extends Controller
{
    /**
     * Allowed ticket statuses.
     */
    private const STATUSES = [
        'open',
        'in_progress',
        'resolved',
        'closed',
        'cancelled',
    ];

    /*
    |--------------------------------------------------------------------------
    | Get Help Request Listing
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        abort_if(!$user, 403, 'Unauthorized access.');

        $query = GetHelp::query();

        // Super Admin / Admin: All tickets
        if (
            $user->hasRole('Super Admin') ||
            $user->hasRole('Admin')
        ) {
            // Admin and Super Admin can view all tickets.
        } elseif ($user->hasRole('Support Executive')) {

            // Support Executive can view assigned tickets only.
            $query->where('assigned_to', $user->id);

        } elseif ($user->hasRole('Customer')) {

            // Customer can view their own tickets only.
            $query->where('created_by', $user->id);

        } else {

            abort(403, 'You do not have permission to access support tickets.');
        }

        /*
        |--------------------------------------------------------------------------
        | Status Counts
        |--------------------------------------------------------------------------
        */

        $statusCounts = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        foreach (self::STATUSES as $ticketStatus) {

            $statusCounts[$ticketStatus] =
                (int) ($statusCounts[$ticketStatus] ?? 0);
        }

        /*
        |--------------------------------------------------------------------------
        | Selected Status
        |--------------------------------------------------------------------------
        */

        $status = request()->query('status', 'open');

        if (!in_array($status, self::STATUSES, true)) {
            $status = 'open';
        }

        /*
        |--------------------------------------------------------------------------
        | Get Tickets
        |--------------------------------------------------------------------------
        */

        $getHelps = (clone $query)
            ->with([
                'customer',
                'supportExecutive',
                'creator',
                'updater',
                'replies.user',
                'booking.puja',
                'booking.package',
                'sanatanEventBooking',
                'ticketBooking',
                'pujaBooking',
            ])
            ->where('status', $status)
            ->latest('id')
            ->get();

        return view(
            'admin.support-tickets.index',
            compact(
                'getHelps',
                'status',
                'statusCounts'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Reply / Follow Up AND Update Ticket Status
    |--------------------------------------------------------------------------
    */

    public function trackReply(
        Request $request,
        string $ticketnumber
    ) {

        $user = Auth::user();

        abort_if(!$user, 403, 'Please login to reply.');

        /*
        |--------------------------------------------------------------------------
        | 1. Find Ticket
        |--------------------------------------------------------------------------
        */

        $ticket = GetHelp::where(
            'ticket_number',
            $ticketnumber
        )->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 2. Role-Based Authorization
        |--------------------------------------------------------------------------
        */

        $isAdmin =
            $user->hasRole('Super Admin') ||
            $user->hasRole('Admin');

        $isAssignedExecutive =
            $user->hasRole('Support Executive') &&
            (string) $ticket->assigned_to ===
            (string) $user->id;

        $isCustomer =
            !$isAdmin &&
            !$isAssignedExecutive &&
            $user->hasRole('Customer') &&
            (string) $ticket->created_by ===
            (string) $user->id;

        // Only authorized users can reply.
        abort_unless(
            $isAdmin || $isAssignedExecutive || $isCustomer,
            403,
            'You are not authorized to reply to this ticket.'
        );

        /*
        |--------------------------------------------------------------------------
        | 3. Determine Status Permission
        |--------------------------------------------------------------------------
        */

        $canUpdateStatus = $isAdmin || $isAssignedExecutive;

        /*
        |--------------------------------------------------------------------------
        | 4. Validate Request
        |--------------------------------------------------------------------------
        */

        $rules = [

            'remark' => [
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

        if ($canUpdateStatus) {

            // Admin / Super Admin / Assigned Support Executive.
            $rules['status'] = [
                'required',
                'string',
                'in:' . implode(',', self::STATUSES),
            ];

        } else {

            // Customer cannot change ticket status.
            $rules['status'] = [
                'prohibited',
            ];
        }

        $validated = $request->validate(
            $rules,
            [

                'remark.required' =>
                    'Please enter your reply.',

                'remark.max' =>
                    'Reply cannot exceed 5000 characters.',

                'status.required' =>
                    'Please select ticket status.',

                'status.in' =>
                    'Please select a valid ticket status.',

                'status.prohibited' =>
                    'Customers are not allowed to change ticket status.',

                'attachment.mimes' =>
                    'Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.',

                'attachment.max' =>
                    'Attachment size cannot exceed 5 MB.',

            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 5. Upload Attachment
        |--------------------------------------------------------------------------
        */

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {

            $file = $request->file('attachment');

            $attachmentName = $file->getClientOriginalName();

            $attachmentPath = $file->store(
                'get-help/replies',
                'public'
            );

            if (!$attachmentPath) {

                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Unable to upload attachment. Please try again.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Save Reply And Update Ticket
        |--------------------------------------------------------------------------
        */

        try {

            DB::transaction(function () use (
                $ticket,
                $user,
                $validated,
                $attachmentPath,
                $attachmentName
            ) {

                /*
                |--------------------------------------------------------------------------
                | Lock Ticket
                |--------------------------------------------------------------------------
                */

                $lockedTicket = GetHelp::where(
                    'id',
                    $ticket->id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | Recheck Authorization After Lock
                |--------------------------------------------------------------------------
                */

                $isAdmin =
                    $user->hasRole('Super Admin') ||
                    $user->hasRole('Admin');

                $isAssignedExecutive =
                    $user->hasRole('Support Executive') &&
                    (string) $lockedTicket->assigned_to ===
                    (string) $user->id;
                $isCustomer =
                    !$isAdmin &&
                    !$isAssignedExecutive &&
                    $user->hasRole('Customer') &&
                    (string) $lockedTicket->created_by ===
                    (string) $user->id;

                abort_unless(
                    $isAdmin || $isAssignedExecutive || $isCustomer,
                    403,
                    'You are no longer authorized to reply to this ticket.'
                );
                $canUpdateStatus = $isAdmin || $isAssignedExecutive;

                /*
                |--------------------------------------------------------------------------
                | Store Previous Status
                |--------------------------------------------------------------------------
                */

                $previousStatus = $lockedTicket->status;

                /*
                |--------------------------------------------------------------------------
                | 1. Save Conversation Reply
                |--------------------------------------------------------------------------
                */

                SupportTicketReply::create([

                    // Existing support_tickets relationship.
                    'support_ticket_id' => null,
                    // Correct Get Help relationship.
                    'get_help_id' => $lockedTicket->id,

                    'user_id' => $user->id,

                    'remark' => $validated['remark'],

                    // Customer reply status remains NULL.
                    // Staff reply stores selected status.
                    'status' => $canUpdateStatus
                        ? $validated['status']
                        : null,

                    'attachment' => $attachmentPath,

                    'attachment_name' => $attachmentName,

                    'created_by' => $user->id,

                    'updated_by' => $user->id,

                ]);

                /*
                |--------------------------------------------------------------------------
                | 2. Update Main Ticket Status
                |--------------------------------------------------------------------------
                */

                if ($canUpdateStatus) {

                    $newStatus = $validated['status'];

                    $lockedTicket->status = $newStatus;

                    /*
                    |--------------------------------------------------------------------------
                    | Resolved Timestamp
                    |--------------------------------------------------------------------------
                    */

                    if ($newStatus === 'resolved') {

                        // Set timestamp only when newly resolved.
                        if ($previousStatus !== 'resolved') {

                            $lockedTicket->resolved_at = now();

                        }

                    } else {

                        // Clear resolved timestamp when reopened
                        // or moved to another status.
                        $lockedTicket->resolved_at = null;

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | 3. Update Audit Information
                |--------------------------------------------------------------------------
                */

                $lockedTicket->updated_by = $user->id;

                $lockedTicket->save();

            });

        } catch (\Throwable $exception) {

            /*
            |--------------------------------------------------------------------------
            | Delete Attachment If Database Transaction Fails
            |--------------------------------------------------------------------------
            */

            if ($attachmentPath) {

                Storage::disk('public')->delete(
                    $attachmentPath
                );

            }

            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Unable to submit your reply. Please try again.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Success Message
        |--------------------------------------------------------------------------
        */

        if ($canUpdateStatus) {

            $message = 'Your reply has been submitted and ticket status has been updated successfully.';

        } else {

            $message = 'Your reply has been submitted successfully. Ticket status remains unchanged.';
        }

        return redirect()
            ->back()
            ->with('success', $message);
    }
}