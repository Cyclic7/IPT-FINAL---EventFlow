@extends('layouts.app')

@section('title', 'My Registrations')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">My Registrations</h2>
            <a href="{{ route('attendee.events.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                Browse Events
            </a>
        </div>

        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($registrations->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($registrations as $registration)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $registration->event->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $registration->event->start_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('attendee.registrations.show', $registration) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                @if($registration->status === 'confirmed')
                                <a href="{{ route('registrations.verify', $registration) }}" class="text-cyan-300 hover:text-cyan-200 mr-3" target="_blank">Verify</a>
                                <a href="{{ route('attendee.registrations.download', $registration) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Download PDF</a>
                                @endif
                                @if($registration->status === 'pending')
                                <form action="{{ route('attendee.registrations.destroy', $registration) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Cancel this registration?')">Cancel</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $registrations->links() }}
                </div>
                @else
                <p class="text-gray-600">You haven't registered for any events yet.</p>
                <a href="{{ route('attendee.events.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800">Browse upcoming events →</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
