<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GetHelpEscalationReply extends Model
{
    protected $table = 'gethelp_escalation_replies';

    protected $fillable = [
        'escalation_id',
        'user_id',
        'remark',
        'attachment',
        'attachment_name',
        'message_type',
        'status',
        'created_by',
        'updated_by',
    ];

    public function escalation(): BelongsTo
    {
        return $this->belongsTo(
            GetHelpEscalation::class,
            'escalation_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}