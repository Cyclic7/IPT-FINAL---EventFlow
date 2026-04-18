<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function organizedEvents()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'generated_by');
    }

    public function dashboardRouteName(): string
    {
        if ($this->hasRole(Role::Admin->value)) {
            return 'admin.dashboard';
        }

        if ($this->hasRole(Role::Organizer->value)) {
            return 'organizer.dashboard';
        }

        return 'attendee.dashboard';
    }
}
