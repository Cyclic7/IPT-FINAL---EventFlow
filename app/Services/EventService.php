<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;

class EventService
{
    /**
     * Get upcoming events with available slots.
     *
     * @return Collection
     */
    public function getUpcomingEventsWithAvailableSlots(): Collection
    {
        return Event::with(['organizer', 'category'])
            ->where('status', 'published')
            ->where('start_date', '>', now())
            ->get()
            ->filter(fn ($event) => $event->hasAvailableSlots())
            ->sortBy('start_date')
            ->values();
    }
}
