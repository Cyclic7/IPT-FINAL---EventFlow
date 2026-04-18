@extends('layouts.app')

@section('title', $event->title . ' - Admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Event Overview</p>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $event->title }}</h1>
                        <p class="mt-2 text-gray-600">{{ $event->description }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">
                            Edit Event
                        </a>
                        <a href="{{ route('admin.events.index') }}" class="rounded border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50">
                            Back
                        </a>
                    </div>
                </div>

                @if($event->cover_image)
                <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="mt-6 h-72 w-full rounded-lg object-cover">
                @endif

                <div class="mt-6 grid gap-4 md:grid-cols-4">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Organizer</p>
                        <p class="font-semibold text-gray-900">{{ $event->organizer?->name ?? 'Unassigned' }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="font-semibold text-gray-900">{{ $event->category?->name ?? 'Uncategorized' }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Capacity</p>
                        <p class="font-semibold text-gray-900">{{ $event->confirmedRegistrationsCount() }} / {{ $event->max_capacity }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-semibold capitalize text-gray-900">{{ $event->status }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="text-sm text-gray-500">Starts</p>
                        <p class="font-semibold text-gray-900">{{ $event->start_date->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="text-sm text-gray-500">Ends</p>
                        <p class="font-semibold text-gray-900">{{ $event->end_date->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Registration Summary</h2>
                    <div class="mt-4 space-y-3">
                        @forelse(['pending', 'confirmed', 'cancelled'] as $status)
                            <div class="flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3">
                                <span class="capitalize text-gray-600">{{ $status }}</span>
                                <span class="font-semibold text-gray-900">{{ $registrationSummary[$status] ?? 0 }}</span>
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Registrations</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($event->registrations->sortByDesc('registered_at')->take(10) as $registration)
                            <div class="rounded-lg border border-gray-200 px-4 py-3">
                                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $registration->user?->name ?? 'Unknown User' }}</p>
                                        <p class="text-sm text-gray-600">{{ $registration->user?->email }}</p>
                                        <p class="mt-1 text-sm capitalize text-gray-500">Status: {{ $registration->status }}</p>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        @if($registration->status === 'pending')
                                            <form action="{{ route('admin.registrations.confirm', $registration) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                                                    Confirm
                                                </button>
                                            </form>
                                        @endif

                                        @if($registration->status !== 'cancelled')
                                            <form action="{{ route('admin.registrations.cancel', $registration) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded border border-rose-300 px-4 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No registrations yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
