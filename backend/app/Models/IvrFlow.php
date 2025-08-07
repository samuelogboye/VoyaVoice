<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IvrFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'flow_data',
        'entry_point',
        'is_active',
        'language',
        'timeout_seconds',
        'max_attempts',
    ];

    protected function casts(): array
    {
        return [
            'flow_data' => 'array',
            'is_active' => 'boolean',
            'timeout_seconds' => 'integer',
            'max_attempts' => 'integer',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function getFlowSteps(): array
    {
        return $this->flow_data['steps'] ?? [];
    }

    public function getWelcomeMessage(): ?string
    {
        $steps = $this->getFlowSteps();
        $welcomeStep = collect($steps)->firstWhere('type', 'welcome');
        
        return $welcomeStep['message'] ?? null;
    }

    public function getMenuOptions(): array
    {
        $steps = $this->getFlowSteps();
        $menuStep = collect($steps)->firstWhere('type', 'menu');
        
        return $menuStep['options'] ?? [];
    }
}