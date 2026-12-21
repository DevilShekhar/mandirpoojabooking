<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GetHelp;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_if(!$user, 403, 'Unauthorized access.');

        $query = GetHelp::query();

        // Role-based access
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {

            // Admin can view all requests.

        } elseif ($user->hasRole('Support Executive')) {

            $query->where('assigned_to', $user->id);

        } elseif ($user->hasRole('Customer')) {

            $query->where('created_by', $user->id);

        } else {
            abort(403, 'You do not have permission to access support tickets.');
        }

        $allowedStatuses = [
            'open',
            'in_progress',
            'resolved',
            'closed',
            'cancelled',
        ];

        // Status counts
        $statusCounts = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Selected status
        $status = request()->query('status', 'open');

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'open';
        }

        // Get Help requests
        $getHelps = (clone $query)
            ->with([
                'customer',
                'supportExecutive',
                'creator',
                'updater',
                'booking.puja',
                'booking.package',
                'sanatanEventBooking',
                'ticketBooking',
                'pujaBooking',
            ])
            ->where('status', $status)
            ->latest('id')
            ->get();

        return view('admin.support-tickets.index', compact(
            'getHelps',
            'status',
            'statusCounts'
        ));
    }
}