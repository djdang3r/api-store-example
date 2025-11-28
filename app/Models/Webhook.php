<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'events',
        'secret',
        'is_active',
        'max_retries',
        'timeout',
        'headers',
        'description',
        'last_triggered_at',
    ];

    protected function casts(): array
    {
        return [
            'events' => 'array',
            'is_active' => 'boolean',
            'max_retries' => 'integer',
            'timeout' => 'integer',
            'headers' => 'array',
            'last_triggered_at' => 'datetime',
        ];
    }

    /**
     * Get the logs for the webhook.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(WebhookLog::class);
    }

    /**
     * Scope a query to only include active webhooks.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by event.
     */
    public function scopeForEvent($query, $event)
    {
        return $query->whereJsonContains('events', $event);
    }
}
