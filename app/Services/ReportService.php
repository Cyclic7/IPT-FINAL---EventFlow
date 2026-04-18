<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Get top events by confirmed registrations in the last 90 days.
     *
     * @param int $limit
     * @return Collection
     */
    public function getTopEventsByRegistrations(int $limit = 5): Collection
    {
        return Event::with('organizer')
            ->whereHas('registrations', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->withCount(['registrations as confirmed_count' => function ($query) {
                $query->where('status', 'confirmed');
            }])
            ->where('start_date', '>=', now()->subDays(90))
            ->orderByDesc('confirmed_count')
            ->limit($limit)
            ->get();
    }
}
