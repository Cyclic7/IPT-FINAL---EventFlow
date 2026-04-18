<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Collection;

class RegistrationService
{
    /**
     * Get registration summary by event (counts grouped by status).
     *
     * @param int $eventId
     * @return Collection
     */
    public function getRegistrationSummaryByEvent(int $eventId): Collection
    {
        return Registration::where('event_id', $eventId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
    }
}
