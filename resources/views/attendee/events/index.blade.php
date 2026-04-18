@extends('layouts.app')

@section('title', 'Browse Events - Attendee')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-semibold mb-6">Upcoming Events with Available Slots</h2>

        @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="ef-legacy-card rounded-lg shadow-md overflow-hidden">
                @if($event->cover_image)
                <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="w-full h-48 object-cover">
                @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">No image</span>
                </div>
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $event->title }}</h3>
                    <p class="text-gray-600 mb-2">{{ $event->start_date->format('M d, Y H:i') }}</p>
                    <p class="text-gray-600 mb-4">{{ $event->location }}</p>
                    <p class="text-gray-700 mb-4">{{ Str::limit($event->description, 100) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">{{ $event->confirmedRegistrationsCount() }} / {{ $event->max_capacity }} registered</span>
                        <a href="{{ route('attendee.events.show', $event) }}" class="text-blue-600 hover:text-blue-800 font-medium">View Details →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-600">No upcoming events with available slots at the moment.</p>
        @endif
    </div>
</div>
@endsection
