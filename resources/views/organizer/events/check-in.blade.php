@extends('layouts.app')

@section('title', 'Check-In - ' . $event->title)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="ef-pill">Organizer Check-In</span>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white">{{ $event->title }}</h1>
                <p class="mt-2 max-w-2xl text-slate-300">Paste a scanned EventFlow verification link or enter a registration ID to validate entry for this event.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('organizer.events.show', $event) }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2 font-medium text-slate-200 hover:bg-white/10">
                    Back to Event
                </a>
                <a href="{{ route('organizer.events.registrations', $event) }}" class="rounded-2xl bg-green-600 px-4 py-2 font-medium text-white hover:bg-green-700">
                    View Registrations
                </a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-white">Scan or Paste Code</h2>
                    <p class="mt-2 text-sm text-slate-300">Accepted formats: registration ID, full `/verify/{id}` URL, or QR asset filename.</p>

                    <form method="POST" action="{{ route('organizer.events.check-in', $event) }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="scan_input" class="mb-2 block text-sm font-semibold uppercase tracking-[0.16em] text-slate-400">QR Input</label>
                            <input
                                id="scan_input"
                                name="scan_input"
                                type="text"
                                value="{{ old('scan_input', $scanInput) }}"
                                placeholder="Paste EventFlow verify link or enter registration ID"
                                class="ef-input-dark"
                                autofocus
                            >
                            @error('scan_input')
                                <p class="mt-2 text-sm font-medium text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($errorMessage)
                            <div class="rounded-2xl border border-rose-400/25 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-100">
                                {{ $errorMessage }}
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="rounded-2xl bg-cyan-600 px-5 py-3 font-semibold text-white hover:bg-cyan-700">
                                Validate Registration
                            </button>
                            <span class="text-sm text-slate-400">Tip: most USB or phone scanners can paste directly into this field.</span>
                        </div>
                    </form>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-white">Recently Confirmed</h3>
                        <div class="mt-4 space-y-3">
                            @forelse($recentConfirmed as $registration)
                                <div class="rounded-2xl bg-white/5 px-4 py-3">
                                    <p class="font-medium text-slate-100">{{ $registration->user->name }}</p>
                                    <p class="mt-1 text-sm text-slate-400">Registration #{{ $registration->id }} • {{ $registration->registered_at->format('M d, Y h:i A') }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400">No confirmed registrations yet for this event.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-white">Validation Result</h2>

                    @if($result)
                        <div class="mt-6 rounded-[1.75rem] border px-6 py-6
                            @if($result->status === 'confirmed') border-emerald-400/25 bg-emerald-400/10
                            @elseif($result->status === 'pending') border-amber-400/25 bg-amber-400/10
                            @else border-rose-400/25 bg-rose-400/10
                            @endif">
                            <p class="text-sm uppercase tracking-[0.2em]
                                @if($result->status === 'confirmed') text-emerald-200
                                @elseif($result->status === 'pending') text-amber-200
                                @else text-rose-200
                                @endif">
                                Check-In Decision
                            </p>
                            <h3 class="mt-3 text-3xl font-extrabold text-white">
                                @if($result->status === 'confirmed')
                                    Allow entry
                                @elseif($result->status === 'pending')
                                    Hold for review
                                @else
                                    Deny entry
                                @endif
                            </h3>
                            <p class="mt-3 leading-7
                                @if($result->status === 'confirmed') text-emerald-100
                                @elseif($result->status === 'pending') text-amber-100
                                @else text-rose-100
                                @endif">
                                @if($result->status === 'confirmed')
                                    This registration is confirmed for this event and can be accepted at the entrance.
                                @elseif($result->status === 'pending')
                                    This registration belongs to the correct event, but it is still pending. Ask the attendee to wait for organizer confirmation.
                                @else
                                    This registration is cancelled and should not be accepted for entry.
                                @endif
                            </p>
                        </div>

                        <div class="mt-6 grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl bg-white/5 p-4">
                                <p class="text-sm uppercase tracking-[0.16em] text-slate-400">Attendee</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $result->user->name }}</p>
                                <p class="text-sm text-slate-300">{{ $result->user->email }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4">
                                <p class="text-sm uppercase tracking-[0.16em] text-slate-400">Registration</p>
                                <p class="mt-2 text-lg font-semibold text-white">#{{ $result->id }}</p>
                                <p class="text-sm text-slate-300">Registered {{ $result->registered_at->format('M d, Y h:i A') }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4">
                                <p class="text-sm uppercase tracking-[0.16em] text-slate-400">Event Date</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $result->event->start_date->format('M d, Y') }}</p>
                                <p class="text-sm text-slate-300">{{ $result->event->start_date->format('h:i A') }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4">
                                <p class="text-sm uppercase tracking-[0.16em] text-slate-400">Verification</p>
                                <a href="{{ route('registrations.verify', $result) }}" target="_blank" class="mt-2 inline-block text-lg font-semibold text-cyan-300 hover:text-cyan-200">
                                    Open public verification page
                                </a>
                            </div>
                        </div>

                        @if($result->status === 'pending')
                            <div class="mt-6">
                                <form action="{{ route('organizer.registrations.confirm', $result) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-2xl bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700">
                                        Confirm Registration Now
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="mt-6 rounded-[1.75rem] border border-white/10 bg-white/5 px-6 py-10 text-center">
                            <h3 class="text-2xl font-bold text-white">Waiting for a scan</h3>
                            <p class="mt-3 text-slate-300">Once a registration ID or EventFlow verification link is submitted, the entry decision will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
