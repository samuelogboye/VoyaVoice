<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'caller_id',
        'callee_id',
        'caller_sip_account_id',
        'callee_sip_account_id',
        'call_id',
        'direction',
        'status',
        'started_at',
        'answered_at',
        'ended_at',
        'duration',
        'recording_path',
        'quality_metrics',
        'disconnect_reason',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'answered_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration' => 'integer',
            'quality_metrics' => 'array',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caller_id');
    }

    public function callee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'callee_id');
    }

    public function callerSipAccount(): BelongsTo
    {
        return $this->belongsTo(SipAccount::class, 'caller_sip_account_id');
    }

    public function calleeSipAccount(): BelongsTo
    {
        return $this->belongsTo(SipAccount::class, 'callee_sip_account_id');
    }

    public function wasAnswered(): bool
    {
        return $this->answered_at !== null;
    }

    public function hasRecording(): bool
    {
        return $this->recording_path !== null;
    }

    public function getFormattedDuration(): string
    {
        if (!$this->duration) {
            return '00:00';
        }

        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}