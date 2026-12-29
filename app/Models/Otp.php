<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Otp extends Model
{
    protected $fillable = [
        'email',
        'otp_hash',
        'registration_data',
        'attempts',
        'expires_at',
        'last_sent_at',
    ];

    protected $casts = [
        'registration_data' => 'array',
        'expires_at' => 'datetime',
        'last_sent_at' => 'datetime',
    ];

    public function verification(): HasOne
    {
        return $this->hasOne(OtpVerification::class);
    }
}