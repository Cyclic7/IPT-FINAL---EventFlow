@extends('layouts.app')

@section('title', 'Reports - Organizer')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Organizer Reports</p>
                        <h1 class="mt-2 text-3xl font-bold text-white">Download event registration summaries</h1>
                        <p class="mt-3 max-w-3xl text-slate-300">
                            Generate a PDF report for each event you manage to review registration volume and attendee status at a glance.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-cyan-400/20 bg-cyan-400/10 px-5 py-4">
                        <p class="text-sm uppercase tracking-[0.18em] text-cyan-200">Managed Events</p>
                        <p class="mt-2 text-3xl font-bold text-white">{{ $events->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-white">Event Reports</h2>

                @if($events->isEmpty())
                    <p class="mt-4 text-sm text-slate-300">No events are assigned to your organizer account yet.</p>
                @else
                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-[0.18em] text-slate-400">
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Date</th>
                                    <th class="px-4 py-3">Registrations</th>
                                    <th class="px-4 py-3">Report</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach($events as $event)
                                    <tr class="text-sm text-slate-200">
                                        <td class="px-4 py-4">
                                            <p class="font-semibold text-white">{{ $event->title }}</p>
                                            <p class="mt-1 text-slate-400">{{ $event->location }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase
                                                @if($event->status === 'published') bg-emerald-400/15 text-emerald-200
                                                @elseif($event->status === 'draft') bg-amber-400/15 text-amber-200
                                                @else bg-rose-400/15 text-rose-200
                                                @endif">
                                                {{ $event->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-slate-300">{{ $event->start_date->format('M d, Y h:i A') }}</td>
                                        <td class="px-4 py-4 text-slate-300">{{ $event->registrations_count }}</td>
                                        <td class="px-4 py-4">
                                            <a
                                                href="{{ route('organizer.reports.event', $event) }}"
                                                class="inline-flex items-center rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-400"
                                            >
                                                Download PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
