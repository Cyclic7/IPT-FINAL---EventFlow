<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use App\Enums\Role;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Event $event): bool
    {
        return $user->hasRole(Role::Admin->value)
            || ($user->hasRole(Role::Organizer->value) && $event->organizer_id === $user->id)
            || $event->status === 'published';
    }

    public function create(User $user): bool
    {
        return $user->hasRole([Role::Admin->value, Role::Organizer->value]);
    }

    public function update(User $user, Event $event): bool
    {
        return $user->hasRole(Role::Admin->value) ||
            ($user->hasRole(Role::Organizer->value) && $event->organizer_id === $user->id);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }
}
