<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'domain',
        'settings',
        'is_active',
        'subscription_plan',
        'subscription_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'is_active' => 'boolean',
            'subscription_expires_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function sipAccounts(): HasMany
    {
        return $this->hasMany(SipAccount::class);
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CallLog::class);
    }

    public function ivrFlows(): HasMany
    {
        return $this->hasMany(IvrFlow::class);
    }

    public function isActive(): bool
    {
        return $this->is_active && 
               ($this->subscription_expires_at === null || $this->subscription_expires_at->isFuture());
    }

    public function getMaxSipAccounts(): int
    {
        return match($this->subscription_plan) {
            'basic' => 10,
            'professional' => 50,
            'enterprise' => 200,
            default => 5,
        };
    }
}