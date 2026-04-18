<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class UserService
{
    /**
     * Get attendees with multiple confirmed registrations.
     *
     * @return Collection
     */
    public function getAttendeesWithMultipleRegistrations(): Collection
    {
        return User::role('attendee')
            ->whereHas('registrations', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->withCount(['registrations as confirmed_registrations_count' => function ($query) {
                $query->where('status', 'confirmed');
            }])
            ->having('confirmed_registrations_count', '>', 1)
            ->orderByDesc('confirmed_registrations_count')
            ->get();
    }
}
