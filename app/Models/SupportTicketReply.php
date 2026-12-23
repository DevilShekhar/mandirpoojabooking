<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicketReply extends Model
{
    protected $table = 'support_ticket_replies';

    protected $fillable = [
        'support_ticket_id',
        'get_help_id',
        'user_id',
        'remark',
        'status',
        'attachment',
        'attachment_name',
        'created_by',
        'updated_by',
    ];

    // Existing Support Ticket relationship
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(
            SupportTicket::class,
            'support_ticket_id',
            'id'
        );
    }
    // Get Help relationship
    public function getHelp(): BelongsTo
    {
        return $this->belongsTo(GetHelp::class,'get_help_id','id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}