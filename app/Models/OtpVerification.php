<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtpVerification extends Model
{
    protected $fillable = [
        'otp_id',
        'user_id',
        'email',
        'is_verified',
        'verified_at',
        'ip_address',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function otp(): BelongsTo
    {
        return $this->belongsTo(Otp::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}