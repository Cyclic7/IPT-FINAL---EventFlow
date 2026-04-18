@extends('layouts.app')

@section('title', 'Organizer Dashboard - EventFlow')

@section('content')
<div class="ef-container py-10">
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <span class="ef-pill">Organizer Control</span>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white">My events overview</h1>
            <p class="mt-2 max-w-2xl text-slate-300">Watch capacity, confirm traction, and jump from summary to registrations without digging around.</p>
        </div>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="ef-stat">
            <h3 class="text-lg font-medium text-slate-500">Total Events</h3>
            <p class="text-4xl font-bold text-cyan-600">{{ $totalEvents }}</p>
        </div>
        <div class="ef-stat">
            <h3 class="text-lg font-medium text-slate-500">Total Registrations</h3>
            <p class="text-4xl font-bold text-emerald-600">{{ $totalRegistrations }}</p>
        </div>
        <div class="ef-panel-dark flex items-center justify-center p-6">
            <a href="{{ route('organizer.events.create') }}" class="block w-full rounded-2xl bg-gradient-to-r from-cyan-500 to-sky-500 px-4 py-3 text-center font-semibold text-white shadow-lg shadow-cyan-900/30 transition hover:-translate-y-0.5">
                Create New Event
            </a>
        </div>
    </div>

    <div class="ef-panel overflow-hidden">
        <div class="p-6">
            <h3 class="mb-4 text-lg font-semibold text-slate-900">My Events</h3>
            <div class="overflow-x-auto">
                <table class="ef-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Event</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Registrations</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($events as $event)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $event->title }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $event->start_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    @if($event->status === 'published') bg-emerald-100 text-emerald-800
                                    @elseif($event->status === 'draft') bg-slate-100 text-slate-700
                                    @else bg-rose-100 text-rose-800
                                    @endif">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $event->confirmed_count }} confirmed / {{ $event->max_capacity }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('organizer.events.show', $event) }}" class="mr-3 font-medium text-cyan-700 hover:text-cyan-900">View</a>
                                <a href="{{ route('organizer.events.registrations', $event) }}" class="font-medium text-emerald-700 hover:text-emerald-900">Registrations</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
