<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class PasswordReset extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'email',
        'token',
        'ip_address',
        'user_agent',
        'expires_at',
        'used_at',
        'is_used',
        'attempts',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function isValid()
    {
        return !$this->is_used && !$this->isExpired() && $this->attempts < 3;
    }

    public function markAsUsed()
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
        ]);
    }

    public function incrementAttempts()
    {
        $this->increment('attempts');
    }
}
