<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\Role as RoleEnum;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        Permission::findOrCreate('manage users', 'web');
        Permission::findOrCreate('manage all events', 'web');
        Permission::findOrCreate('view all reports', 'web');
        Permission::findOrCreate('create events', 'web');
        Permission::findOrCreate('edit own events', 'web');
        Permission::findOrCreate('delete own events', 'web');
        Permission::findOrCreate('view own event registrations', 'web');
        Permission::findOrCreate('generate event reports', 'web');
        Permission::findOrCreate('register for events', 'web');
        Permission::findOrCreate('view own registrations', 'web');
        Permission::findOrCreate('cancel own registrations', 'web');

        // Create roles
        $admin = Role::findOrCreate(RoleEnum::Admin->value, 'web');
        $organizer = Role::findOrCreate(RoleEnum::Organizer->value, 'web');
        $attendee = Role::findOrCreate(RoleEnum::Attendee->value, 'web');

        // Assign permissions to roles
        $admin->givePermissionTo(Permission::all());

        $organizer->givePermissionTo([
            'create events',
            'edit own events',
            'delete own events',
            'view own event registrations',
            'generate event reports',
        ]);

        $attendee->givePermissionTo([
            'register for events',
            'view own registrations',
            'cancel own registrations',
        ]);
    }
}
