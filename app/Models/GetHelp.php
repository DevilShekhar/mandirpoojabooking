<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GetHelp extends Model
{
    protected $table = 'gethelp';

    protected $fillable = [
        'ticket_number',
        'online_order_id',
        'sanatan_event_order_id',
        'ticket_booking_order_id',
        'puja_booking_order_id',
        'customer_id',
        'help_category',
        'subject',
        'description',
        'attachment',
        'status',
        'priority',
        'assigned_to',
        'admin_remark',
        'resolved_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // Customer
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Assigned Support Executive
    public function supportExecutive(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Online Puja Booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(
            OnlinePujaOrder::class,
            'online_order_id',
            'id'
        );
    }

    // Sanatan Event Booking
    public function sanatanEventBooking(): BelongsTo
    {
        return $this->belongsTo(
            Sanatan::class,
            'sanatan_event_order_id',
            'id'
        );
    }

    // Darshan / Ticket Booking
    public function ticketBooking(): BelongsTo
    {
        return $this->belongsTo(
            TicketBooking::class,
            'ticket_booking_order_id',
            'razorpay_order_id'
        );
    }

    // Mandir Puja Booking
    public function pujaBooking(): BelongsTo
    {
        return $this->belongsTo(
            PujaBooking::class,
            'puja_booking_order_id',
            'id'
        );
    }

    // Ticket conversation
    public function replies(): HasMany
    {
        return $this->hasMany(
            SupportTicketReply::class,
            'support_ticket_id',
            'id'
        )
        ->with('user')
        ->orderBy('created_at', 'asc');
    }
}