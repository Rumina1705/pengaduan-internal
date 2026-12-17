<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginConfirmationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'token_hash',
        'status',
        'remember',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'approved_at',
        'denied_at',
        'otp_sent_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'remember' => 'boolean',
            'approved_at' => 'datetime',
            'denied_at' => 'datetime',
            'otp_sent_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return !$this->expires_at || now()->greaterThanOrEqualTo($this->expires_at);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending' && !$this->isExpired();
    }
}
