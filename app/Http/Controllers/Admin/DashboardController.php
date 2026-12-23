<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PujaBooking;
use App\Models\TempleProduct;
use App\Models\Sanatan;
use App\Models\CustomerBookingCancellation;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\News;
use App\Models\Puja;
use App\Models\HomeBanner;
use App\Models\Deity;
use App\Models\PujaCategory;
use App\Models\PujaBookingPayment;
use App\Models\OnlinePuja;
use App\Models\OnlinePujaOrder;
use App\Models\GetHelp;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdminDashboard = $user->hasAnyRole(['Super Admin', 'Admin']);
        $fromDate = null;
        $toDate = null;
        $fromDateTime = null;
        $toDateTime = null;
        $hasDateFilter = false;
        $dateWiseCounts = [];
        $dateWisePayments = [];
        if ($isAdminDashboard) {
            $validated = request()->validate([
                'from_date' => ['nullable', 'date'],
                'to_date' => ['nullable', 'date'],
            ]);
            $fromDate = $validated['from_date'] ?? null;
            $toDate = $validated['to_date'] ?? null;
            $hasDateFilter = !empty($fromDate) || !empty($toDate);
            if ($hasDateFilter) {
                $fromDate = $fromDate ?: $toDate;
                $toDate = $toDate ?: $fromDate;
                $fromDateCarbon = Carbon::parse($fromDate)->startOfDay();
                $toDateCarbon = Carbon::parse($toDate)->endOfDay();
                if ($fromDateCarbon->gt($toDateCarbon)) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'to_date' => 'The To Date must be after or equal to the From Date.',
                        ]);
                }
                $fromDate = $fromDateCarbon->toDateString();
                $toDate = $toDateCarbon->toDateString();
                $fromDateTime = $fromDateCarbon;
                $toDateTime = $toDateCarbon;
            }
        }
        $bookingCount = 0;
        $bookings = collect();
        $sanatanEventBookingCount = 0;
        $sanatanEventBookings = collect();
        $cancellationCount = 0;
        $cancellations = collect();
        $ticketBookingCount = 0;
        $ticketBookings = collect();
        $templeProductCount = 0;
        $templeProducts = collect();
        $samgriBookingCount = 0;
        $samgriBookings = collect();
        $completedSamgriBookingCount = 0;
        $completedSamgriBookings = collect();
        $sanatanEventCount = 0;
        $activeSanatanEventCount = 0;
        $inactiveSanatanEventCount = 0;
        $sanatanEvents = collect();
        $successfulPujaBookingCount = 0;
        $successfulPujaBookings = collect();
        $failedPujaPaymentCount = 0;
        $failedPujaPayments = collect();
        $cancelledPujaBookingCount = 0;
        $cancelledPujaBookings = collect();
        $completedPujaBookingCount = 0;
        $completedPujaBookingAmount = 0;
        $panditCount = 0;
        $pandits = collect();
        $newsCount = 0;
        $newsList = collect();
        $pujaCount = 0;
        $pujas = collect();
        $customerCancellationCount = 0;
        $customerCancellations = collect();
        $managerTicketBookingCount = 0;
        $managerTicketBookings = collect();
        $homeBannerCount = 0;
        $templeRegistrationCount = 0;
        $pendingTempleRegistrationCount = 0;
        $approvedTempleRegistrationCount = 0;
        $rejectedTempleRegistrationCount = 0;
        $totalUsersCount = 0;
        $deityCount = 0;
        $pujaCategoryCount = 0;
        $ticketPaidCount = 0;
        $ticketPaidAmount = 0;
        $ticketCancelledCount = 0;
        $ticketCancelledAmount = 0;
        $ticketConfirmedCount = 0;
        $ticketCompletedCount = 0;
        $ticketNotReachedCount = 0;
        // Puja booking status counts
        $pujaConfirmedCount = 0;
        $pujaCompletedCount = 0;
        $pujaNotReachedCount = 0;
        $pujaStatusCancelledCount = 0;

        $eventPaidCount = 0;
        $eventPaidAmount = 0;
        $eventCancelledCount = 0;
        $eventCancelledAmount = 0;
        $eventRefundCount = 0;
        $eventRefundAmount = 0;
        $eventConfirmedCount = 0;
        $eventCompletedCount = 0;

        $pujaPaidCount = 0;
        $pujaPaidAmount = 0;
        $pujaCancelledCount = 0;
        $pujaCancelledAmount = 0;
        $pujaRefundCount = 0;
        $pujaRefundAmount = 0;
        $completedSanatanEventBookingCount = 0;
        $completedSanatanEventBookingAmount = 0;
        $onlinePujaCount = 0;
        $completedOnlinePujaCount = 0;
        $inProcessOnlinePujaCount = 0;
        $cancelledOnlinePujaCount = 0;
        $activeUsersCount = 0;
        $inactiveUsersCount = 0;
        // Support Executive Dashboard
        $supportTicketCount = 0;
        $openSupportTicketCount = 0;
        $inProgressSupportTicketCount = 0;
        $resolvedSupportTicketCount = 0;
        $closedSupportTicketCount = 0;
        $supportTickets = collect();

        $adminSupportTicketCount = 0;
        $adminOpenSupportTicketCount = 0;
        $adminInProgressSupportTicketCount = 0;
        $adminResolvedSupportTicketCount = 0;
        $adminClosedSupportTicketCount = 0;

        $getHelpCount = 0;
        $getHelpTickets = collect();

        $completedSanatanEventBookings = collect();
        if ($isAdminDashboard) {
            $onlinePujaCount = OnlinePuja::count();
            $completedOnlinePujaCount = OnlinePuja::where('status', 2)->count();
            $inProcessOnlinePujaCount = OnlinePuja::where('status', 1)->count();
            $cancelledOnlinePujaCount = OnlinePuja::where('status', 0)->count();

        } else {
            $onlinePujaCount = OnlinePuja::where('created_by', $user->id)->count();
            $completedOnlinePujaCount = OnlinePuja::where('created_by', $user->id)->where('status', 2)->count();
            $inProcessOnlinePujaCount = OnlinePuja::where('created_by', $user->id)->where('status', 1)->count();
            $cancelledOnlinePujaCount = OnlinePuja::where('created_by', $user->id)->where('status', 0)->count();
        }
        if ($user->hasRole('Customer')) {
            $bookingQuery = PujaBooking::where('user_id', $user->id);
            $bookingCount = (clone $bookingQuery)->count();
            $bookings = $bookingQuery
                ->with(['temple','puja','pujaPackage'])->latest()->take(5)->get();
            $sanatanEventBookingQuery = DB::table('sanatan_event_orders as bookings')->where('bookings.user_id', $user->id);
            $sanatanEventBookingCount = (clone $sanatanEventBookingQuery)->count();
            $sanatanEventBookings = $sanatanEventBookingQuery
                ->leftJoin('sanatans as events', 'events.id', '=', 'bookings.sanatan_id')
                ->select('bookings.*','events.name as event_name')
                ->orderByDesc('bookings.created_at')->take(5)->get();
            $cancellationQuery = CustomerBookingCancellation::where('customer_id', $user->id);
            $cancellationCount = (clone $cancellationQuery)->count();
            $cancellations = $cancellationQuery
                ->with(['booking.puja','booking.pujaPackage'])
                ->latest()->take(5)->get();
            $ticketBookingQuery = DB::table('ticket_bookings')
                ->join('temples', 'temples.id', '=', 'ticket_bookings.temple_id')
                ->where('ticket_bookings.user_id', $user->id)
                ->where('ticket_bookings.payment_status', 'paid')
                ->where('ticket_bookings.booking_status', 'confirmed')
                ->select(
                    'ticket_bookings.razorpay_order_id',
                    'ticket_bookings.user_id',
                    'ticket_bookings.temple_id',
                    'ticket_bookings.booking_date',
                    'ticket_bookings.payment_status',
                    'ticket_bookings.booking_status',
                    'temples.name as temple_name',
                    DB::raw('MIN(ticket_bookings.booking_reference) AS booking_reference'),
                    DB::raw('COUNT(ticket_bookings.id) AS total_members'),
                    DB::raw('SUM(ticket_bookings.price) AS total_amount'),
                    DB::raw('MAX(ticket_bookings.id) AS latest_id')
                )
                ->groupBy(
                    'ticket_bookings.razorpay_order_id',
                    'ticket_bookings.user_id',
                    'ticket_bookings.temple_id',
                    'ticket_bookings.booking_date',
                    'ticket_bookings.payment_status',
                    'ticket_bookings.booking_status',
                    'temples.name'
                );
            $ticketBookingCount = DB::query()->fromSub(clone $ticketBookingQuery, 'ticket_orders')->count();
            $ticketBookings = (clone $ticketBookingQuery)->orderByDesc('latest_id')->take(5)->get();
            // Get Help Tickets
$getHelpQuery = GetHelp::where('customer_id', $user->id);

$getHelpCount = (clone $getHelpQuery)->count();

$getHelpTickets = (clone $getHelpQuery)
    ->latest('id')
    ->take(5)
    ->get();
        }
        // Darshan Verification Officer Dashboard
        // Darshan Verification Officer Dashboard
        if ($user->hasRole('Darshan Verification Officer')) {
            $templeId = $user->temple_id;
            if (empty($templeId)) {
                abort(403, 'No temple is assigned to your account.');
            }
            $ticketQuery = DB::table('ticket_bookings')->where('temple_id', $templeId);
            $ticketBookingCount = (clone $ticketQuery)->count();
            $ticketConfirmedCount = (clone $ticketQuery)->where('booking_status', 'confirmed')->count();
            $ticketCancelledCount = (clone $ticketQuery)->where('booking_status', 'cancelled')->count();
            $ticketCompletedCount = (clone $ticketQuery)->where('booking_status', 'completed')->count();
            $ticketNotReachedCount = (clone $ticketQuery)->where('booking_status', 'not_reached')->count();
            $ticketCancelRequestedCount = (clone $ticketQuery)->where('booking_status', 'cancel_requested')->count();
            $ticketBookings = (clone $ticketQuery)->orderByDesc('created_at')->take(5)->get();
        }
        if ($user->hasRole('Event Creator')) {
            $sanatanEventQuery = Sanatan::where('created_by', $user->id);
            $sanatanEventCount = (clone $sanatanEventQuery)->count();
            $activeSanatanEventCount = (clone $sanatanEventQuery)->where('status', 1)->count();
            $inactiveSanatanEventCount = (clone $sanatanEventQuery)->where('status', 0)->count();
            $sanatanEvents = (clone $sanatanEventQuery)->latest()->take(5)->get();
            $sanatanEventBookingQuery = DB::table('sanatan_event_orders as bookings')
                ->join('sanatans as events', 'events.id', '=', 'bookings.sanatan_id')
                ->leftJoin('users as customers', 'customers.id', '=', 'bookings.user_id')
                ->where('events.created_by', $user->id)
                ->select(
                    'bookings.*',
                    'events.name as event_name',
                    'customers.name as customer_name',
                    'customers.email as customer_email',
                    'customers.phone as customer_phone'
                );
            $sanatanEventBookingCount = (clone $sanatanEventBookingQuery)->count();
            $sanatanEventBookings = (clone $sanatanEventBookingQuery)
                ->orderByDesc('bookings.created_at')
                ->take(5)
                ->get();
                // Completed bookings belonging to this Event Creator's events
            $completedSanatanEventBookingQuery = DB::table('sanatan_event_orders as bookings')
                ->join('sanatans as events', 'events.id', '=', 'bookings.sanatan_id')
                ->where('events.created_by', $user->id)
                ->where('bookings.booking_status', 'completed');

// Total completed bookings
$completedSanatanEventBookingCount = (clone $completedSanatanEventBookingQuery)
    ->count();

// Total amount from completed bookings
            $completedSanatanEventBookingAmount = (clone $completedSanatanEventBookingQuery)
                ->sum('bookings.amount');
        }
        if ($user->hasRole('Pandit')) {
            $successfulPujaQuery = PujaBooking::with([
                'user',
                'temple',
                'puja',
                'pujaPackage',
            ])->where('pandit_id', $user->id)->where('payment_status', 'paid');
            $successfulPujaBookingCount = (clone $successfulPujaQuery)->count();
            $successfulPujaBookings = (clone $successfulPujaQuery)
                ->latest()
                ->take(5)
                ->get();
            $failedPujaPaymentQuery = PujaBookingPayment::with([
                'user',
                'puja',
                'package',
                'booking',
            ])
                ->where('status', 'failed')
                ->whereHas('booking', function ($query) use ($user) {
                    $query->where('pandit_id', $user->id);
                });
            $failedPujaPaymentCount = (clone $failedPujaPaymentQuery)->count();
            $failedPujaPayments = (clone $failedPujaPaymentQuery)
                ->latest()
                ->take(5)
                ->get();
            $cancelledPujaQuery = PujaBooking::with([
                'user',
                'temple',
                'puja',
                'pujaPackage',
            ])
                ->where('pandit_id', $user->id)
                ->where('booking_status', 'cancelled');
            $cancelledPujaBookingCount = (clone $cancelledPujaQuery)->count();
            $cancelledPujaBookings = (clone $cancelledPujaQuery)
                ->latest()
                ->take(5)
                ->get();
            $completedPujaQuery = PujaBooking::where('pandit_id', $user->id)->where('booking_status', 'completed');
            $completedPujaBookingCount = (clone $completedPujaQuery)->count();
            $completedPujaBookingAmount = (clone $completedPujaQuery)->sum('total_amount');
        }
        // Support Executive Dashboard
        if ($user->hasRole('Support Executive')) {
            $supportTicketQuery = GetHelp::with([
                'customer',
                'supportExecutive',
                'booking',
                'sanatanEventBooking',
                'ticketBooking',
                'pujaBooking',
                'replies.user',
            ])->where('assigned_to', $user->id);
            $supportTicketCount = (clone $supportTicketQuery)->count();
            $openSupportTicketCount = (clone $supportTicketQuery)->where('status', 'open')->count();
            $inProgressSupportTicketCount = (clone $supportTicketQuery)->where('status', 'in_progress')->count();
            $resolvedSupportTicketCount = (clone $supportTicketQuery)->where('status', 'resolved')->count();
            $closedSupportTicketCount = (clone $supportTicketQuery)->where('status', 'closed')->count();
            $supportTickets = (clone $supportTicketQuery)->latest()->take(5)->get();
        }
        if ($user->hasRole('Temple Manager')) {
            $templeIds = $user->temples()
                ->wherePivot('approval_status', 'approved')
                ->pluck('temples.id');
            $panditRole = Role::where('name', 'Pandit')->where('guard_name', 'web')->first();
            if ($panditRole && $templeIds->isNotEmpty()) {
                $panditQuery = User::query()
                    ->where(function ($query) use ($panditRole) {
                        $query->where('role_id', $panditRole->id)
                            ->orWhereHas('roles', function ($roleQuery) {
                                $roleQuery->where('name', 'Pandit')
                                    ->where('guard_name', 'web');
                            });
                    })
                    ->whereHas('temples', function ($templeQuery) use ($templeIds) {
                        $templeQuery->whereIn('temples.id', $templeIds)
                            ->where('temple_user.approval_status', 'approved');
                    })
                    ->with(['temples' => function ($query) use ($templeIds) {
                        $query->whereIn('temples.id', $templeIds)
                            ->wherePivot('approval_status', 'approved');
                    }]);
                $panditCount = (clone $panditQuery)->count();
                $pandits = (clone $panditQuery)->latest()->take(5)->get();
            }
            if ($templeIds->isNotEmpty()) {
                $newsQuery = News::with('temple')->whereIn('temple_id', $templeIds);
                $newsCount = (clone $newsQuery)->count();
                $newsList = (clone $newsQuery)->latest()->take(5)->get();
            }
            $pujaQuery = Puja::with(['temple', 'deity', 'pujaCategory']);
            if (!$isAdminDashboard) {
                $pujaQuery->where('created_by', $user->id);
            }
            $pujaCount = (clone $pujaQuery)->count();
            $pujas = (clone $pujaQuery)->latest()->take(5)->get();
            $successfulPujaQuery = PujaBooking::with([
                'user',
                'temple',
                'deity',
                'puja',
                'pujaPackage',
                'pandit',
            ])
                ->where('payment_status', 'paid')
                ->whereIn('temple_id', $templeIds);
            $successfulPujaBookingCount = (clone $successfulPujaQuery)->count();
            $successfulPujaBookings = (clone $successfulPujaQuery)
                ->latest()
                ->take(5)
                ->get();
            $failedPujaPaymentQuery = PujaBookingPayment::with([
                'user',
                'puja',
                'package',
                'booking',
            ])
                ->where('status', 'failed')
                ->whereHas('booking', function ($query) use ($templeIds) {
                    $query->whereIn('temple_id', $templeIds);
                });
            $failedPujaPaymentCount = (clone $failedPujaPaymentQuery)->count();
            $failedPujaPayments = (clone $failedPujaPaymentQuery)
                ->latest()
                ->take(5)
                ->get();
            $cancelledPujaQuery = PujaBooking::with([
                'user',
                'temple',
                'deity',
                'puja',
                'pujaPackage',
                'pandit',
            ])
                ->where('booking_status', 'cancelled')
                ->whereIn('temple_id', $templeIds);
            $cancelledPujaBookingCount = (clone $cancelledPujaQuery)->count();
            $cancelledPujaBookings = (clone $cancelledPujaQuery)
                ->latest()
                ->take(5)
                ->get();
            if ($templeIds->isNotEmpty()) {
                $customerCancellationQuery = CustomerBookingCancellation::with([
                    'booking.user',
                    'booking.temple',
                    'booking.puja',
                    'booking.pujaPackage',
                    'customer',
                ])->whereHas('booking', function ($query) use ($templeIds) {
                    $query->whereIn('temple_id', $templeIds);
                });

                $customerCancellationCount = (clone $customerCancellationQuery)->count();
                $customerCancellations = $customerCancellationQuery->latest()->take(5)->get();
            }
            if ($templeIds->isNotEmpty()) {
                $managerTicketBookingQuery = DB::table('ticket_bookings')
                    ->join('users', 'users.id', '=', 'ticket_bookings.user_id')
                    ->join('temples', 'temples.id', '=', 'ticket_bookings.temple_id')
                    ->whereIn('ticket_bookings.temple_id', $templeIds)
                    ->where('ticket_bookings.payment_status', 'paid')
                    ->where('ticket_bookings.booking_status', 'confirmed')
                    ->select(
                        'ticket_bookings.razorpay_order_id',
                        'ticket_bookings.user_id',
                        'ticket_bookings.temple_id',
                        'ticket_bookings.booking_date',
                        'ticket_bookings.payment_status',
                        'ticket_bookings.booking_status',
                        'users.name as customer_name',
                        'users.email as customer_email',
                        'temples.name as temple_name',
                        DB::raw('MIN(ticket_bookings.booking_reference) AS booking_reference'),
                        DB::raw('COUNT(ticket_bookings.id) AS total_members'),
                        DB::raw('SUM(ticket_bookings.price) AS total_amount'),
                        DB::raw('MAX(ticket_bookings.id) AS latest_id')
                    )
                    ->groupBy(
                        'ticket_bookings.razorpay_order_id',
                        'ticket_bookings.user_id',
                        'ticket_bookings.temple_id',
                        'ticket_bookings.booking_date',
                        'ticket_bookings.payment_status',
                        'ticket_bookings.booking_status',
                        'users.name',
                        'users.email',
                        'temples.name'
                    );

                $managerTicketBookingCount = DB::query()->fromSub(clone $managerTicketBookingQuery, 'ticket_orders')->count();
                $managerTicketBookings = (clone $managerTicketBookingQuery)->orderByDesc('latest_id')->take(5)->get();
            }
        }
        if ($isAdminDashboard) {
            $getHelpQuery = GetHelp::query();
            $adminSupportTicketCount = (clone $getHelpQuery)->count();
            $adminOpenSupportTicketCount = (clone $getHelpQuery)->where('status', 'open')->count();
            $adminInProgressSupportTicketCount = (clone $getHelpQuery)->where('status', 'in_progress')->count();
            $adminResolvedSupportTicketCount = (clone $getHelpQuery)->where('status', 'resolved')->count();
            $adminClosedSupportTicketCount = (clone $getHelpQuery)->where('status', 'closed')->count();
            $homeBannerCount = HomeBanner::count();
            $sanatanEventQuery = Sanatan::query();
            $sanatanEventCount = (clone $sanatanEventQuery)->count();
            $activeSanatanEventCount = (clone $sanatanEventQuery)->where('status', 1)->count();
            $inactiveSanatanEventCount = (clone $sanatanEventQuery)->where('status', 0)->count();
            $sanatanEvents = (clone $sanatanEventQuery)->latest()->take(5)->get();
            $templeRegistrationCount = DB::table('temple_user')->count();
            $pendingTempleRegistrationCount = DB::table('temple_user')->where('approval_status', 'pending')->count();
            $approvedTempleRegistrationCount = DB::table('temple_user')->where('approval_status', 'approved')->count();
            $rejectedTempleRegistrationCount = DB::table('temple_user')->where('approval_status', 'rejected')->count();
            $userQuery = User::query();
            $totalUsersCount = (clone $userQuery)->count();
            $activeUsersCount = (clone $userQuery)->where('status', 1)->count();
            $inactiveUsersCount = (clone $userQuery)->where('status', 0)->count();
            $newsCount = News::count();
            $samgriBookingQuery = PujaBooking::whereNotNull('selected_products')
                ->whereJsonLength('selected_products', '>', 0)
                ->where('samgri_otp_verified', 0)
                ->whereDate('schedule_date', '>=', today());

            $samgriBookingCount = $samgriBookingQuery->count();

            $completedSamgriBookingQuery = PujaBooking::whereNotNull('selected_products')
                ->whereJsonLength('selected_products', '>', 0)
                ->where('samgri_otp_verified', 1);

            $completedSamgriBookingCount = $completedSamgriBookingQuery->count();
            $deityCount = Deity::count();
            $pujaCategoryCount = PujaCategory::count();
            $pujaCount = Puja::count();
            $sanatanEventBookingCount = DB::table('sanatan_event_orders')->count();
            $successfulPujaBookingCount = PujaBooking::where('payment_status', 'paid')->count();
            $failedPujaPaymentCount = PujaBookingPayment::where('status', 'failed')->count();
            $cancelledPujaBookingCount = PujaBooking::where('booking_status', 'cancelled')->count();
            // Puja Booking Status-wise Counts
            $pujaConfirmedCount = PujaBooking::where('booking_status', 'confirmed')
                ->count();

            $pujaCompletedCount = PujaBooking::where('booking_status', 'completed')
                ->count();

            $pujaNotReachedCount = PujaBooking::where('booking_status', 'not_reached')
                ->count();

            $pujaStatusCancelledCount = PujaBooking::where('booking_status', 'cancelled')
                ->count();
            $ticketPaidQuery = DB::table('ticket_bookings')->where('payment_status', 'paid')->where('booking_status', 'confirmed');
            // Total ticket booking records
            // Total ticket booking records
            $ticketBookingCount = DB::table('ticket_bookings')->count();
            // Booking status counts — count booking records, not distinct Razorpay orders
            $ticketConfirmedCount = DB::table('ticket_bookings')
                ->where('booking_status', 'confirmed')
                ->count();
            $ticketCompletedCount = DB::table('ticket_bookings')
                ->where('booking_status', 'completed')
                ->count();
            $ticketNotReachedCount = DB::table('ticket_bookings')
                ->where('booking_status', 'not_reached')
                ->count();
            $ticketCancelledCount = DB::table('ticket_bookings')
                ->where('booking_status', 'cancelled')
                ->count();
            // Paid booking amount/count — keep these separate from booking-status counts
            $ticketPaidQuery = DB::table('ticket_bookings')
                ->where('payment_status', 'paid')
                ->where('booking_status', 'confirmed');
            $ticketPaidCount = (clone $ticketPaidQuery)
                ->whereNotNull('razorpay_order_id')
                ->distinct()
                ->count('razorpay_order_id');
            $ticketPaidAmount = (clone $ticketPaidQuery)->sum('price');
            $ticketCancelledQuery = DB::table('ticket_bookings')
                ->where('booking_status', 'cancelled');
            $ticketCancelledAmount = (clone $ticketCancelledQuery)->sum('price');

            $ticketCancelledQuery = DB::table('ticket_bookings')->where('booking_status', 'cancelled');
            $ticketCancelledCount = (clone $ticketCancelledQuery)->whereNotNull('razorpay_order_id')->distinct()->count('razorpay_order_id');
            $ticketCancelledAmount = (clone $ticketCancelledQuery)->sum('price');
 
            $eventPaidQuery = DB::table('sanatan_event_orders')->where('payment_status', 'paid');
            $eventPaidCount = (clone $eventPaidQuery)->count();
            $eventPaidAmount = (clone $eventPaidQuery)->sum('amount');

            $eventConfirmedQuery = DB::table('sanatan_event_orders')->where('booking_status', 'confirmed');
            $eventConfirmedCount = (clone $eventConfirmedQuery)->count();
            $eventCompletedQuery = DB::table('sanatan_event_orders')->where('booking_status', 'completed');
            $eventCompletedCount = (clone $eventCompletedQuery)->count();
            $eventCancelledQuery = DB::table('sanatan_event_orders')->where('booking_status', 'cancelled');
            $eventCancelledCount = (clone $eventCancelledQuery)->count();
            $eventCancelledAmount = (clone $eventCancelledQuery)->sum('amount');

            $eventRefundQuery = DB::table('sanatan_event_orders')->where('refund_status', 'processed');
            $eventRefundCount = (clone $eventRefundQuery)->count();
            $eventRefundAmount = (clone $eventRefundQuery)->sum('refund_amount');

            $pujaPaidQuery = PujaBooking::where('payment_status', 'paid');
            $pujaPaidCount = (clone $pujaPaidQuery)->count();
            $pujaPaidAmount = (clone $pujaPaidQuery)->sum('total_amount');

            $pujaCancelledQuery = PujaBooking::where('booking_status', 'cancelled');
            $pujaCancelledCount = (clone $pujaCancelledQuery)->count();
            $pujaCancelledAmount = (clone $pujaCancelledQuery)->sum('total_amount');

            $pujaRefundQuery = CustomerBookingCancellation::where('refund_status', 'processed');
            $pujaRefundCount = (clone $pujaRefundQuery)->count();
            $pujaRefundAmount = (clone $pujaRefundQuery)->sum('refund_amount');
            if ($hasDateFilter) {
                 // Define date filter FIRST before using it
                $applyDateFilter = function ($query, $column = 'created_at') use ($fromDateTime, $toDateTime) {
                    return $query->whereBetween($column, [
                        $fromDateTime,
                        $toDateTime,
                    ]);
                };
                $dateWiseCounts['get_help_tickets'] = $applyDateFilter(GetHelp::query())->count();
                $dateWiseCounts['get_help_open'] = $applyDateFilter(GetHelp::where('status', 'open'))->count();
                $dateWiseCounts['get_help_in_progress'] = $applyDateFilter(GetHelp::where('status', 'in_progress'))->count();
                $dateWiseCounts['get_help_resolved'] = $applyDateFilter(GetHelp::where('status', 'resolved'))->count();
                $dateWiseCounts['get_help_closed'] = $applyDateFilter(GetHelp::where('status', 'closed'))->count();
                $dateWiseCounts['home_banners'] = $applyDateFilter(HomeBanner::query())->count();
                $dateWiseCounts['sanatan_events'] = $applyDateFilter(Sanatan::query())->count();
                $dateWiseCounts['temple_registrations'] = $applyDateFilter(DB::table('temple_user'))->count();
                $dateWiseCounts['approved_temples'] = $applyDateFilter(DB::table('temple_user')->where('approval_status', 'approved'))->count();
                $dateWiseCounts['rejected_temples'] = $applyDateFilter(DB::table('temple_user')->where('approval_status', 'rejected'))->count();
                $dateWiseCounts['pending_temples'] = $applyDateFilter( DB::table('temple_user')->where('approval_status', 'pending'))->count();
                $dateWiseCounts['users'] = $applyDateFilter(User::query())->count();
                $dateWiseCounts['active_users'] = $applyDateFilter(
                    User::whereDoesntHave('roles', function ($query) {
                        $query->whereIn('name', ['Admin', 'Super Admin']);
                    })->where('status', 1)
                )->count();
                $dateWiseCounts['inactive_users'] = $applyDateFilter(
                    User::whereDoesntHave('roles', function ($query) {
                        $query->whereIn('name', ['Admin', 'Super Admin']);
                    })->where('status', 0)
                )->count();
                $dateWiseCounts['news'] = $applyDateFilter(News::query())->count();
                // Include historical bookings for selected historical dates.
                $dateWiseCounts['samgri_bookings'] = $applyDateFilter(
                    PujaBooking::whereNotNull('selected_products')
                        ->whereJsonLength('selected_products', '>', 0)
                        ->where('samgri_otp_verified', 0)
                )->count();
                $dateWiseCounts['completed_samgri'] = $applyDateFilter(
                    PujaBooking::whereNotNull('selected_products')
                        ->whereJsonLength('selected_products', '>', 0)
                        ->where('samgri_otp_verified', 1)
                )->count();
                $dateWiseCounts['deities'] = $applyDateFilter(Deity::query())->count();
                $dateWiseCounts['puja_categories'] = $applyDateFilter(PujaCategory::query())->count();
                $dateWiseCounts['pujas'] = $applyDateFilter(Puja::query())->count();
                $dateWiseCounts['sanatan_event_bookings'] = $applyDateFilter(DB::table('sanatan_event_orders'))->count();
                $dateWiseCounts['successful_puja_bookings'] = $applyDateFilter(PujaBooking::where('payment_status', 'paid'))->count();
                $dateWiseCounts['failed_puja_payments'] = $applyDateFilter(PujaBookingPayment::where('status', 'failed'))->count();
                $dateWiseCounts['cancelled_puja_bookings'] = $applyDateFilter(PujaBooking::where('booking_status', 'cancelled'))->count();
                // Date-wise Puja Booking Status Counts
                $dateWiseCounts['puja_confirmed'] = $applyDateFilter(PujaBooking::where('booking_status', 'confirmed'))->count();
                $dateWiseCounts['puja_completed'] = $applyDateFilter(PujaBooking::where('booking_status', 'completed'))->count();
                $dateWiseCounts['puja_not_reached'] = $applyDateFilter(PujaBooking::where('booking_status', 'not_reached'))->count();
                $dateWiseCounts['puja_status_cancelled'] = $applyDateFilter(PujaBooking::where('booking_status', 'cancelled'))->count();
                $dateWiseCounts['online_pujas'] = $applyDateFilter(OnlinePuja::query())->count();
                $dateWiseCounts['completed_online_pujas'] = $applyDateFilter(OnlinePuja::where('status', 2))->count();
                $dateWiseCounts['in_process_online_pujas'] = $applyDateFilter(OnlinePuja::where('status', 1))->count();
                $dateWiseCounts['cancelled_online_pujas'] = $applyDateFilter(OnlinePuja::where('status', 0))->count();
                $ticketPaidDateQuery = $applyDateFilter(DB::table('ticket_bookings')->where('payment_status', 'paid')->where('booking_status', 'confirmed'));
                // Date-wise ticket booking status counts
                $dateWiseCounts['ticket_bookings'] = $applyDateFilter(
                    DB::table('ticket_bookings')
                )->count();
                $dateWiseCounts['ticket_confirmed'] = $applyDateFilter(
                    DB::table('ticket_bookings')->where('booking_status', 'confirmed')
                )->count();
                $dateWiseCounts['ticket_completed'] = $applyDateFilter(
                    DB::table('ticket_bookings')->where('booking_status', 'completed')
                )->count();
                $dateWiseCounts['ticket_not_reached'] = $applyDateFilter(
                    DB::table('ticket_bookings')->where('booking_status', 'not_reached')
                )->count();
                $dateWiseCounts['ticket_cancelled'] = $applyDateFilter(
                    DB::table('ticket_bookings')->where('booking_status', 'cancelled')
                )->count();
                $ticketCancelledDateQuery = $applyDateFilter(
                    DB::table('ticket_bookings')
                        ->where('booking_status', 'cancelled')
                );
                $dateWisePayments['ticket'] = [
                    'paid_count' => (clone $ticketPaidDateQuery)
                        ->whereNotNull('razorpay_order_id')
                        ->distinct()
                        ->count('razorpay_order_id'),

                    'paid_amount' => (clone $ticketPaidDateQuery)->sum('price'),
                    'cancelled_count' => (clone $ticketCancelledDateQuery)
                        ->whereNotNull('razorpay_order_id')
                        ->distinct()
                        ->count('razorpay_order_id'),
                    'cancelled_amount' => (clone $ticketCancelledDateQuery)->sum('price'),
                    'refund_count' => null,
                    'refund_amount' => null,
                ];
                $eventPaidDateQuery = $applyDateFilter(
                    DB::table('sanatan_event_orders')
                        ->where('payment_status', 'paid')
                );
                $eventCancelledDateQuery = $applyDateFilter(
                    DB::table('sanatan_event_orders')
                        ->where('booking_status', 'cancelled')
                );
                $eventConfirmedDateQuery = $applyDateFilter(
                    DB::table('sanatan_event_orders')
                    ->where('booking_status', 'confirmed')
                );
                $eventCompletedDateQuery = $applyDateFilter(
                    DB::table('sanatan_event_orders')
                    ->where('booking_status', 'completed')
                );
                $eventRefundDateQuery = $applyDateFilter(
                    DB::table('sanatan_event_orders')
                        ->where('refund_status', 'processed')
                );
                $dateWisePayments['event'] = [
                    'paid_count' => (clone $eventPaidDateQuery)->count(),
                    'paid_amount' => (clone $eventPaidDateQuery)->sum('amount'),
                    'cancelled_count' => (clone $eventCancelledDateQuery)->count(),
                    'cancelled_amount' => (clone $eventCancelledDateQuery)->sum('amount'),
                    'refund_count' => (clone $eventRefundDateQuery)->count(),
                    'refund_amount' => (clone $eventRefundDateQuery)->sum('refund_amount'),
                    'confirmed_count' => (clone $eventConfirmedDateQuery)->count(),
                    'completed_count' => (clone $eventCompletedDateQuery)->count(),
                ];
                $eventConfirmedCount = $dateWisePayments['event']['confirmed_count'];
                $eventCompletedCount = $dateWisePayments['event']['completed_count'];
                $pujaPaidDateQuery = $applyDateFilter(
                    PujaBooking::where('payment_status', 'paid')
                );
                $pujaCancelledDateQuery = $applyDateFilter(
                    PujaBooking::where('booking_status', 'cancelled')
                );
                $pujaRefundDateQuery = $applyDateFilter(
                    CustomerBookingCancellation::where('refund_status', 'processed')
                );
                $dateWisePayments['puja'] = [
                    'paid_count' => (clone $pujaPaidDateQuery)->count(),
                    'paid_amount' => (clone $pujaPaidDateQuery)->sum('total_amount'),
                    'cancelled_count' => (clone $pujaCancelledDateQuery)->count(),
                    'cancelled_amount' => (clone $pujaCancelledDateQuery)->sum('total_amount'),
                    'refund_count' => (clone $pujaRefundDateQuery)->count(),
                    'refund_amount' => (clone $pujaRefundDateQuery)->sum('refund_amount'),
                ];
                $homeBannerCount = $dateWiseCounts['home_banners'];
                $sanatanEventCount = $dateWiseCounts['sanatan_events'];
                $templeRegistrationCount = $dateWiseCounts['temple_registrations'];
                $approvedTempleRegistrationCount = $dateWiseCounts['approved_temples'];
                $rejectedTempleRegistrationCount = $dateWiseCounts['rejected_temples'];
                $pendingTempleRegistrationCount = $dateWiseCounts['pending_temples'];
                $totalUsersCount = $dateWiseCounts['users'];
                $activeUsersCount = $dateWiseCounts['active_users'];
                $inactiveUsersCount = $dateWiseCounts['inactive_users'];
                $newsCount = $dateWiseCounts['news'];
                $samgriBookingCount = $dateWiseCounts['samgri_bookings'];
                $completedSamgriBookingCount = $dateWiseCounts['completed_samgri'];
                $deityCount = $dateWiseCounts['deities'];
                $pujaCategoryCount = $dateWiseCounts['puja_categories'];
                $pujaCount = $dateWiseCounts['pujas'];
                $sanatanEventBookingCount = $dateWiseCounts['sanatan_event_bookings'];
                $successfulPujaBookingCount = $dateWiseCounts['successful_puja_bookings'];
                $failedPujaPaymentCount = $dateWiseCounts['failed_puja_payments'];
                $cancelledPujaBookingCount = $dateWiseCounts['cancelled_puja_bookings'];
                $pujaConfirmedCount = $dateWiseCounts['puja_confirmed'];
                $pujaCompletedCount = $dateWiseCounts['puja_completed'];
                $pujaNotReachedCount = $dateWiseCounts['puja_not_reached'];
                $pujaStatusCancelledCount = $dateWiseCounts['puja_status_cancelled'];
                $onlinePujaCount = $dateWiseCounts['online_pujas'];
                $completedOnlinePujaCount = $dateWiseCounts['completed_online_pujas'];
                $inProcessOnlinePujaCount = $dateWiseCounts['in_process_online_pujas'];
                $cancelledOnlinePujaCount = $dateWiseCounts['cancelled_online_pujas'];
                $ticketPaidCount = $dateWisePayments['ticket']['paid_count'];
                $ticketBookingCount = $dateWiseCounts['ticket_bookings'];
                $ticketConfirmedCount = $dateWiseCounts['ticket_confirmed'];
                $ticketCompletedCount = $dateWiseCounts['ticket_completed'];
                $ticketNotReachedCount = $dateWiseCounts['ticket_not_reached'];
                $ticketCancelledCount = $dateWiseCounts['ticket_cancelled'];
                $ticketPaidAmount = $dateWisePayments['ticket']['paid_amount'];
                $ticketCancelledAmount = $dateWisePayments['ticket']['cancelled_amount'];
                $eventPaidCount = $dateWisePayments['event']['paid_count'];
                $eventPaidAmount = $dateWisePayments['event']['paid_amount'];
                $eventCancelledCount = $dateWisePayments['event']['cancelled_count'];
                $eventCancelledAmount = $dateWisePayments['event']['cancelled_amount'];
                $eventRefundCount = $dateWisePayments['event']['refund_count'];
                $eventRefundAmount = $dateWisePayments['event']['refund_amount'];
                $pujaPaidCount = $dateWisePayments['puja']['paid_count'];
                $pujaPaidAmount = $dateWisePayments['puja']['paid_amount'];
                $pujaCancelledCount = $dateWisePayments['puja']['cancelled_count'];
                $pujaCancelledAmount = $dateWisePayments['puja']['cancelled_amount'];
                $pujaRefundCount = $dateWisePayments['puja']['refund_count'];
                $pujaRefundAmount = $dateWisePayments['puja']['refund_amount'];
                $adminSupportTicketCount = $dateWiseCounts['get_help_tickets'];
                $adminOpenSupportTicketCount = $dateWiseCounts['get_help_open'];
                $adminInProgressSupportTicketCount = $dateWiseCounts['get_help_in_progress'];
                $adminResolvedSupportTicketCount = $dateWiseCounts['get_help_resolved'];
                $adminClosedSupportTicketCount = $dateWiseCounts['get_help_closed'];
            }
        }
        return view('dashboard', compact(
            'bookingCount',
            'bookings',
            'sanatanEventBookingCount',
            'sanatanEventBookings',
            'cancellationCount',
            'cancellations',
            'ticketBookingCount',
            'ticketBookings',
            'ticketConfirmedCount',
            'ticketCompletedCount',
            'ticketNotReachedCount',
            'ticketCancelledCount',
            'templeProductCount',
            'templeProducts',
            'samgriBookingCount',
            'samgriBookings',
            'completedSamgriBookingCount',
            'completedSamgriBookings',
            'sanatanEventCount',
            'sanatanEvents',
            'activeSanatanEventCount',
            'inactiveSanatanEventCount',
            'successfulPujaBookingCount',
            'successfulPujaBookings',
            'failedPujaPaymentCount',
            'failedPujaPayments',
            'cancelledPujaBookingCount',
            'cancelledPujaBookings',
            'pujaConfirmedCount',
            'pujaCompletedCount',
            'pujaNotReachedCount',
            'pujaStatusCancelledCount',
            'panditCount',
            'pandits',
            'newsCount',
            'newsList',
            'pujaCount',
            'pujas',
            'customerCancellationCount',
            'customerCancellations',
            'managerTicketBookingCount',
            'managerTicketBookings',
            'homeBannerCount',
            'templeRegistrationCount',
            'pendingTempleRegistrationCount',
            'approvedTempleRegistrationCount',
            'rejectedTempleRegistrationCount',
            'totalUsersCount',
            'deityCount',
            'pujaCategoryCount',
            'ticketPaidCount',
            'ticketPaidAmount',
            'ticketCancelledCount',
            'ticketCancelledAmount',
            'eventPaidCount',
            'eventPaidAmount',
            'eventConfirmedCount',
            'eventCancelledCount',
            'eventCompletedCount',
            'eventCancelledAmount',
            'eventRefundCount',
            'eventRefundAmount',
            'pujaPaidCount',
            'pujaPaidAmount',
            'pujaCancelledCount',
            'pujaCancelledAmount',
            'pujaRefundCount',
            'pujaRefundAmount',
            'completedPujaBookingCount',
            'completedPujaBookingAmount',
            'completedSanatanEventBookingCount',
            'completedSanatanEventBookingAmount',
            'onlinePujaCount',
            'completedOnlinePujaCount',
            'inProcessOnlinePujaCount',
            'cancelledOnlinePujaCount',
            'dateWiseCounts',
            'dateWisePayments',
            'fromDate',
            'toDate',
            'hasDateFilter',
            'activeUsersCount',
            'inactiveUsersCount',
            'supportTicketCount',
            'openSupportTicketCount',
            'inProgressSupportTicketCount',
            'resolvedSupportTicketCount',
            'closedSupportTicketCount',
            'supportTickets',
            'adminSupportTicketCount',
            'adminOpenSupportTicketCount',
            'adminInProgressSupportTicketCount',
            'adminResolvedSupportTicketCount',
            'adminClosedSupportTicketCount',
            'getHelpCount',
'getHelpTickets',
        ));
    }
}
