@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($event->cover_image)
                <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="w-full h-64 object-cover rounded-lg mb-6">
                @endif

                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $event->title }}</h1>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="text-sm text-gray-500">Date & Time</p>
                        <p class="font-medium">{{ $event->start_date->format('M d, Y H:i') }} - {{ $event->end_date->format('H:i') }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-medium">{{ $event->location }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="text-sm text-gray-500">Available Slots</p>
                        <p class="font-medium">{{ $availableSlots }} of {{ $event->max_capacity }} remaining</p>
                    </div>
                </div>

                <div class="prose max-w-none mb-6">
                    <h3 class="text-lg font-semibold mb-2">Description</h3>
                    <p class="text-gray-700">{{ $event->description }}</p>
                </div>

                <div class="border-t pt-6">
                    <p class="text-gray-600 mb-4">Organized by: {{ $event->organizer->name }}</p>

                    @php
                        $existingRegistration = auth()->user()->registrations()
                            ->where('event_id', $event->id)
                            ->first();
                    @endphp

                    @if($existingRegistration)
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded">
                            You are already registered for this event. Status:
                            <span class="font-semibold">{{ ucfirst($existingRegistration->status) }}</span>
                            <a href="{{ route('attendee.registrations.show', $existingRegistration) }}" class="ml-2 underline">View Registration</a>
                        </div>
                    @elseif($availableSlots > 0)
                        <form action="{{ route('attendee.registrations.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $event->id }}">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded">
                                Register for this Event
                            </button>
                        </form>
                    @else
                        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
                            This event is fully booked.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
