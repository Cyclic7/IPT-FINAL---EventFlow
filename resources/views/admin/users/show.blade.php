@extends('layouts.app')

@section('title', 'User Details - Admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-semibold text-white">User Details</h2>
                <p class="mt-2 text-slate-300">Review account information, role assignment, and activity summary.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-2xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-400">
                    Edit User
                </a>
                <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:bg-white/10">
                    Back to Users
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="ef-legacy-card p-6">
                <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Role</p>
                <p class="mt-3 text-2xl font-bold text-white">{{ ucfirst($user->roles->pluck('name')->first() ?? 'No role') }}</p>
            </div>
            <div class="ef-legacy-card p-6">
                <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Registrations</p>
                <p class="mt-3 text-2xl font-bold text-white">{{ $user->registrations()->count() }}</p>
            </div>
            <div class="ef-legacy-card p-6">
                <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Organized Events</p>
                <p class="mt-3 text-2xl font-bold text-white">{{ $user->organizedEvents()->count() }}</p>
            </div>
        </div>

        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-400">Name</p>
                        <p class="mt-2 text-lg font-semibold text-white">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-400">Email</p>
                        <p class="mt-2 text-lg font-semibold text-white">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-400">Email Verified</p>
                        <p class="mt-2 text-lg font-semibold text-white">
                            {{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y h:i A') : 'Not verified' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-400">Joined</p>
                        <p class="mt-2 text-lg font-semibold text-white">{{ $user->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-400">Assigned Roles</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @forelse($user->roles as $role)
                            <span class="rounded-full bg-cyan-400/15 px-3 py-1 text-sm font-semibold text-cyan-200">
                                {{ ucfirst($role->name) }}
                            </span>
                        @empty
                            <span class="text-slate-300">No role assigned.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
