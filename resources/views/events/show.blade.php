@extends('layouts.app')

@section('title', $event->title . ' - EventFlow')

@section('content')
<div class="ef-container py-10">
    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 shadow-2xl shadow-slate-950/20">
        <div class="p-6 sm:p-8">
            @if($event->cover_image)
            <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="mb-8 h-72 w-full rounded-[1.5rem] object-cover">
            @endif

            <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-700">Event overview</span>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">{{ $event->title }}</h1>
                    <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600">{{ $event->description }}</p>
                </div>
                <div class="rounded-[1.5rem] bg-slate-900 px-6 py-5 text-white">
                    <p class="text-xs uppercase tracking-[0.24em] text-cyan-200">Availability</p>
                    <p class="mt-2 text-3xl font-bold">{{ $availableSlots }}</p>
                    <p class="text-sm text-slate-300">spots remaining out of {{ $event->max_capacity }}</p>
                </div>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-[1.5rem] bg-slate-100 p-5">
                    <p class="text-sm text-slate-500">Date & Time</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $event->start_date->format('M d, Y h:i A') }} - {{ $event->end_date->format('h:i A') }}</p>
                </div>
                <div class="rounded-[1.5rem] bg-slate-100 p-5">
                    <p class="text-sm text-slate-500">Location</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $event->location }}</p>
                </div>
                <div class="rounded-[1.5rem] bg-slate-100 p-5">
                    <p class="text-sm text-slate-500">Organizer</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $event->organizer->name }}</p>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-8">
                @auth
                    @role('attendee')
                        @php
                            $existingRegistration = auth()->user()->registrations()->where('event_id', $event->id)->first();
                        @endphp

                        @if($existingRegistration)
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-amber-900">
                                You are already registered for this event. Status:
                                <span class="font-semibold">{{ ucfirst($existingRegistration->status) }}</span>
                                <a href="{{ route('attendee.registrations.show', $existingRegistration) }}" class="ml-2 font-semibold underline">View registration</a>
                            </div>
                        @elseif($availableSlots > 0)
                            <form action="{{ route('attendee.registrations.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="event_id" value="{{ $event->id }}">
                                <button type="submit" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-cyan-500 to-sky-500 px-6 py-3 font-semibold text-white shadow-lg shadow-cyan-900/30 transition hover:-translate-y-0.5">
                                    Register for this Event
                                </button>
                            </form>
                        @else
                            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4 text-rose-800">
                                This event is fully booked.
                            </div>
                        @endif
                    @else
                        <p class="text-slate-600">
                            <a href="{{ route('login') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Log in</a>
                            as an attendee to register for this event.
                        </p>
                    @endrole
                @else
                    <p class="text-slate-600">
                        <a href="{{ route('login') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Log in</a>
                        or
                        <a href="{{ route('register') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">register</a>
                        to attend this event.
                    </p>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
