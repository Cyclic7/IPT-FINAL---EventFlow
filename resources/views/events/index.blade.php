@extends('layouts.app')

@section('title', 'Upcoming Events - EventFlow')

@section('content')
<div class="ef-container py-10">
    <section class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
        <div class="space-y-5">
            <span class="ef-pill">Live Event Directory</span>
            <h1 class="max-w-3xl text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                Discover publish-ready events and keep registration momentum high.
            </h1>
            <p class="max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">
                Browse curated conferences, workshops, and meetups with clear availability, fast registration, and a cleaner overview of what is happening next.
            </p>
        </div>
        <div class="ef-panel-dark grid gap-4 p-6 sm:grid-cols-3 lg:grid-cols-1">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-cyan-200">Published Events</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $events->count() }}</p>
            </div>
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-cyan-200">Smooth Registration</p>
                <p class="mt-2 text-sm leading-6 text-slate-300">See availability before clicking in, so attendees are less likely to hit dead ends.</p>
            </div>
        </div>
    </section>

    <div class="mt-10">
        @if($events->count() > 0)
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($events as $event)
            <article class="group overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 text-slate-900 shadow-xl shadow-slate-950/20 transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                @if($event->cover_image)
                <img src="{{ Storage::disk('public')->url($event->cover_image) }}" alt="{{ $event->title }}" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                @else
                <div class="flex h-56 w-full items-center justify-center bg-gradient-to-br from-slate-900 via-cyan-900 to-amber-500/80">
                    <span class="rounded-full border border-white/20 px-4 py-2 text-sm font-medium text-white/80">No cover image</span>
                </div>
                @endif
                <div class="space-y-5 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
                            {{ $event->category->name ?? 'Featured Event' }}
                        </span>
                        <span class="text-sm font-medium text-slate-500">{{ $event->confirmedRegistrationsCount() }} / {{ $event->max_capacity }} registered</span>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold tracking-tight text-slate-900">{{ $event->title }}</h3>
                        <p class="mt-2 text-sm font-medium text-slate-500">{{ $event->start_date->format('M d, Y \a\t h:i A') }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $event->location }}</p>
                    </div>
                    <p class="text-sm leading-6 text-slate-600">{{ Str::limit($event->description, 120) }}</p>
                    @if($registrationQrCodes->has($event->id))
                    <div class="rounded-[1.5rem] border border-emerald-200 bg-emerald-50 p-4 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-700">Your Event QR</p>
                        <img
                            src="{{ $registrationQrCodes[$event->id]['qrCodeDataUri'] }}"
                            alt="QR Code for {{ $event->title }}"
                            class="mx-auto mt-3 w-full max-w-[180px] rounded-2xl bg-white p-3 shadow-sm"
                        >
                        <p class="mt-3 text-sm text-emerald-800">You are confirmed for this event. Present this code at the entrance.</p>
                    </div>
                    @endif
                    <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                        <span class="text-sm font-medium text-slate-500">
                            {{ max($event->max_capacity - $event->confirmedRegistrationsCount(), 0) }} slots left
                        </span>
                        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                            View details
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="ef-panel-dark p-10 text-center">
            <h2 class="text-2xl font-bold text-white">No upcoming events yet</h2>
            <p class="mt-3 text-slate-300">Once organizers publish new sessions with open capacity, they will appear here.</p>
        </div>
        @endif
    </div>
</div>
@endsection
