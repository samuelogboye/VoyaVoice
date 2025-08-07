<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SipAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'user_id',
        'username',
        'password',
        'display_name',
        'contact',
        'is_active',
        'codec_preferences',
        'call_limit',
        'last_registration',
        'user_agent',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'codec_preferences' => 'array',
            'call_limit' => 'integer',
            'last_registration' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function outgoingCalls(): HasMany
    {
        return $this->hasMany(CallLog::class, 'caller_sip_account_id');
    }

    public function incomingCalls(): HasMany
    {
        return $this->hasMany(CallLog::class, 'callee_sip_account_id');
    }

    public function isRegistered(): bool
    {
        return $this->last_registration && 
               $this->last_registration->diffInMinutes(now()) < 5;
    }

    public function getFullUsername(): string
    {
        return $this->username . '@' . $this->organization->domain;
    }
}