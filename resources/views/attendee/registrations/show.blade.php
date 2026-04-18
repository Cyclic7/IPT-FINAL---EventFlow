@extends('layouts.app')

@section('title', 'Registration Details')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Registration #{{ $registration->id }}</h2>
                    <a href="{{ route('attendee.registrations.index') }}" class="text-blue-600 hover:text-blue-800">← Back to My Registrations</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium mb-4">Event Details</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Event</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $registration->event->title }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Date & Time</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $registration->event->start_date->format('M d, Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Location</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $registration->event->location }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    @if($registration->status === 'confirmed')
                    <div class="text-center">
                        <h3 class="text-lg font-medium mb-4">Your Check-in QR Code</h3>
                        <img src="{{ $qrCodeDataUri }}" alt="QR Code" class="mx-auto max-w-full h-auto rounded-lg bg-white p-4">
                        <p class="mt-4 text-sm text-gray-600">Scan or present this QR code to open the verification page and speed up entry at the event entrance.</p>
                        <a href="{{ route('registrations.verify', $registration) }}" target="_blank" class="mt-3 inline-block text-cyan-300 hover:text-cyan-200">
                            Open verification page
                        </a>
                        <a href="{{ route('attendee.registrations.download', $registration) }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                            Download Confirmation PDF
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
