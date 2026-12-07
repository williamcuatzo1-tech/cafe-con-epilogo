<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'type', 'title', 'kicker', 'highlight', 'description', 'image',
        'starts_at', 'ends_at', 'event_at', 'location',
        'button_text', 'button_url', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at'   => 'date',
        'event_at'  => 'datetime',
        'is_active' => 'boolean',
    ];

    public function scopeVisible($query)
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($w) => $w->whereNull('starts_at')->orWhere('starts_at', '<=', $today))
            ->where(fn ($w) => $w->whereNull('ends_at')->orWhere('ends_at', '>=', $today));
    }

    public function scopeUpcomingEvents($query)
    {
        return $query->visible()
            ->where('type', 'evento')
            ->where(fn ($w) => $w->whereNull('event_at')->orWhere('event_at', '>=', now()))
            ->orderBy('event_at');
    }

    public function isEvent(): bool
    {
        return $this->type === 'evento';
    }

    public function getStatusAttribute(): string
    {
        if (! $this->is_active) {
            return 'Oculta';
        }
        if ($this->starts_at && $this->starts_at->copy()->startOfDay()->isFuture()) {
            return 'Programada';
        }
        if ($this->ends_at && $this->ends_at->copy()->endOfDay()->isPast()) {
            return 'Vencida';
        }
        if ($this->isEvent() && $this->event_at && $this->event_at->isPast()) {
            return 'Finalizado';
        }

        return 'Visible';
    }
}