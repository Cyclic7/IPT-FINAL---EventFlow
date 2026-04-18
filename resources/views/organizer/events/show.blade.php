@extends('layouts.app')

@section('title', $event->title . ' - Organizer')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Your Event</p>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $event->title }}</h1>
                        <p class="mt-2 text-gray-600">{{ $event->description }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('organizer.events.edit', $event) }}" class="rounded bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">
                            Edit Event
                        </a>
                        <a href="{{ route('organizer.events.check-in', $event) }}" class="rounded bg-cyan-600 px-4 py-2 font-medium text-white hover:bg-cyan-700">
                            Check-In
                        </a>
                        <a href="{{ route('organizer.events.registrations', $event) }}" class="rounded bg-green-600 px-4 py-2 font-medium text-white hover:bg-green-700">
                            View Registrations
                        </a>
                    </div>
                </div>

                @if($event->cover_image)
                <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="mt-6 h-72 w-full rounded-lg object-cover">
                @endif

                <div class="mt-6 grid gap-4 md:grid-cols-4">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="font-semibold text-gray-900">{{ $event->category?->name ?? 'Uncategorized' }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-semibold text-gray-900">{{ $event->location }}</p>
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

        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900">Registration Summary</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    @foreach(['pending', 'confirmed', 'cancelled'] as $status)
                        <div class="rounded-lg bg-gray-50 p-4">
                            <p class="text-sm capitalize text-gray-500">{{ $status }}</p>
                            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $registrationSummary[$status] ?? 0 }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
