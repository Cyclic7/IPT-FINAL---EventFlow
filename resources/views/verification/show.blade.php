<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - EventFlow</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="ef-shell px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-6xl">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="ef-pill">QR Event Landing</span>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white">{{ $event->title }}</h1>
                    <p class="mt-3 max-w-3xl text-slate-300">
                        You scanned an EventFlow QR code. This landing page shows the event details together with the registration status for entry.
                    </p>
                </div>
                <div class="rounded-[1.5rem] border border-cyan-400/20 bg-cyan-400/10 px-6 py-5 text-white">
                    <p class="text-xs uppercase tracking-[0.24em] text-cyan-200">Spots Remaining</p>
                    <p class="mt-2 text-3xl font-bold">{{ $availableSlots }}</p>
                    <p class="text-sm text-cyan-50/80">out of {{ $event->max_capacity }} total capacity</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 shadow-2xl shadow-slate-950/20">
                    <div class="p-6 text-slate-900 sm:p-8">
                        @if($event->cover_image)
                            <img
                                src="{{ Storage::disk('public')->url($event->cover_image) }}"
                                alt="{{ $event->title }}"
                                class="mb-8 h-72 w-full rounded-[1.5rem] object-cover"
                            >
                        @endif

                        <div class="mb-8">
                            <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-700">Event details</span>
                            <p class="mt-4 text-base leading-7 text-slate-600">{{ $event->description }}</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-[1.5rem] bg-slate-100 p-5">
                                <p class="text-sm text-slate-500">Date & Time</p>
                                <p class="mt-2 font-semibold text-slate-900">{{ $event->start_date->format('M d, Y h:i A') }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $event->end_date->format('M d, Y h:i A') }}</p>
                            </div>
                            <div class="rounded-[1.5rem] bg-slate-100 p-5">
                                <p class="text-sm text-slate-500">Location</p>
                                <p class="mt-2 font-semibold text-slate-900">{{ $event->location }}</p>
                            </div>
                            <div class="rounded-[1.5rem] bg-slate-100 p-5">
                                <p class="text-sm text-slate-500">Organizer</p>
                                <p class="mt-2 font-semibold text-slate-900">{{ $event->organizer->name }}</p>
                            </div>
                            <div class="rounded-[1.5rem] bg-slate-100 p-5">
                                <p class="text-sm text-slate-500">Category</p>
                                <p class="mt-2 font-semibold text-slate-900">{{ $event->category->name ?? 'Uncategorized' }}</p>
                            </div>
                        </div>

                        <div class="mt-8 border-t border-slate-200 pt-6">
                            <a href="{{ route('events.show', $event) }}" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/30 transition hover:-translate-y-0.5">
                                Open Full Event Page
                            </a>
                        </div>
                    </div>
                </div>

                <div class="ef-legacy-card overflow-hidden rounded-[2rem] shadow-2xl shadow-slate-950/30">
                    <div class="border-b border-white/10 px-6 py-5 sm:px-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Registration ID</p>
                                <p class="mt-2 text-2xl font-bold text-white">#{{ $registration->id }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold
                                @if($registration->status === 'confirmed') bg-emerald-400/15 text-emerald-200
                                @elseif($registration->status === 'pending') bg-amber-400/15 text-amber-200
                                @else bg-rose-400/15 text-rose-200
                                @endif">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-5 px-6 py-6 sm:px-8">
                        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 text-center">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Scanned QR Code</p>
                            <img
                                src="{{ $qrCodeDataUri }}"
                                alt="Registration QR Code"
                                class="mx-auto mt-4 w-full max-w-[280px] rounded-[1.5rem] bg-white p-4"
                            >
                        </div>

                        @if($registration->status === 'confirmed')
                            <div class="rounded-[1.75rem] border border-emerald-400/25 bg-emerald-400/10 p-6">
                                <p class="text-sm uppercase tracking-[0.2em] text-emerald-200">Registration Status</p>
                                <h3 class="mt-3 text-3xl font-extrabold text-white">Confirmed for entry</h3>
                                <p class="mt-3 leading-7 text-emerald-100">
                                    This QR code is active and tied to a confirmed registration for this event.
                                </p>
                            </div>
                        @elseif($registration->status === 'pending')
                            <div class="rounded-[1.75rem] border border-amber-400/25 bg-amber-400/10 p-6">
                                <p class="text-sm uppercase tracking-[0.2em] text-amber-200">Registration Status</p>
                                <h3 class="mt-3 text-3xl font-extrabold text-white">Pending approval</h3>
                                <p class="mt-3 leading-7 text-amber-100">
                                    This registration exists, but it has not been confirmed yet for event entry.
                                </p>
                            </div>
                        @else
                            <div class="rounded-[1.75rem] border border-rose-400/25 bg-rose-400/10 p-6">
                                <p class="text-sm uppercase tracking-[0.2em] text-rose-200">Registration Status</p>
                                <h3 class="mt-3 text-3xl font-extrabold text-white">Not valid</h3>
                                <p class="mt-3 leading-7 text-rose-100">
                                    This registration is cancelled and should not be used for event entry.
                                </p>
                            </div>
                        @endif

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-white/5 p-5">
                                <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Attendee</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $registration->user->name }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-5">
                                <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Registered On</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $registration->registered_at->format('M d, Y') }}</p>
                                <p class="mt-1 text-sm text-slate-300">{{ $registration->registered_at->format('h:i A') }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white/5 p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-400">Verification Link</p>
                            <p class="mt-3 break-all text-sm text-cyan-200">{{ $verificationUrl }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/30 bg-cyan-400/10 px-5 py-3 text-sm font-semibold text-cyan-100 transition hover:bg-cyan-400/20">
                    Explore More Events
                </a>
            </div>
        </div>
    </div>
</body>
</html>
