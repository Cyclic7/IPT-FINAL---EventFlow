@extends('layouts.app')

@section('title', 'My Dashboard - EventFlow')

@section('content')
<div class="ef-container py-10">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="ef-pill">Attendee Workspace</span>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white">My registrations</h1>
            <p class="mt-2 max-w-2xl text-slate-300">Track what you booked, what is still pending, and which confirmations are ready for download.</p>
        </div>
        <a href="{{ route('attendee.events.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/30 bg-cyan-400/10 px-5 py-3 text-sm font-semibold text-cyan-100 shadow-lg shadow-slate-950/20 transition hover:-translate-y-0.5 hover:bg-cyan-400/20">
            Browse Events
        </a>
    </div>

    <div class="ef-legacy-card overflow-hidden">
        <div class="p-6">
            @if($registrations->count() > 0)
            <div class="overflow-x-auto">
                <table class="ef-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Event</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach($registrations as $registration)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-100">{{ $registration->event->title }}</td>
                            <td class="px-6 py-4 text-slate-300">{{ $registration->event->start_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    @if($registration->status === 'confirmed') bg-emerald-400/15 text-emerald-200
                                    @elseif($registration->status === 'pending') bg-amber-400/15 text-amber-200
                                    @else bg-rose-400/15 text-rose-200
                                    @endif">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('attendee.registrations.show', $registration) }}" class="mr-3 font-medium text-cyan-300 hover:text-cyan-200">View</a>
                                @if($registration->status === 'confirmed')
                                <a href="{{ route('attendee.registrations.download', $registration) }}" class="mr-3 font-medium text-sky-300 hover:text-sky-200">Download PDF</a>
                                @endif
                                @if($registration->status === 'pending')
                                <form action="{{ route('attendee.registrations.destroy', $registration) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-300 hover:text-rose-200" onclick="return confirm('Cancel this registration?')">Cancel</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $registrations->links() }}
            </div>
            @else
            <p class="text-slate-300">You haven't registered for any events yet.</p>
            <a href="{{ route('attendee.events.index') }}" class="mt-4 inline-block font-semibold text-cyan-300 hover:text-cyan-200">Browse upcoming events -></a>
            @endif
        </div>
    </div>
</div>
@endsection
