<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GetHelpEscalation extends Model
{
    protected $table = 'gethelp_escalations';

    protected $fillable = [
        'get_help_id',
        'ticket_number',
        'escalated_by',
        'assigned_admin_id',
        'escalation_remark',
        'status',
        'escalated_at',
        'returned_at',
        'resolved_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'escalated_at' => 'datetime',
        'returned_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function getHelp(): BelongsTo
    {
        return $this->belongsTo(GetHelp::class, 'get_help_id');
    }

    public function escalatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(
            GetHelpEscalationReply::class,
            'escalation_id'
        )->orderBy('created_at', 'asc');
    }
}