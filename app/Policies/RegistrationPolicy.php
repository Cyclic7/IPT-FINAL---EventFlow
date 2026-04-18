<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;
use App\Enums\Role;

class RegistrationPolicy
{
    public function view(User $user, Registration $registration): bool
    {
        return $user->id === $registration->user_id ||
            $user->hasRole(Role::Admin->value) ||
            ($user->hasRole(Role::Organizer->value) && $registration->event->organizer_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Attendee->value);
    }

    public function update(User $user, Registration $registration): bool
    {
        return $user->hasRole(Role::Admin->value) ||
            ($user->hasRole(Role::Organizer->value) && $registration->event->organizer_id === $user->id);
    }

    public function delete(User $user, Registration $registration): bool
    {
        return $user->id === $registration->user_id && $registration->status === 'pending';
    }
}
