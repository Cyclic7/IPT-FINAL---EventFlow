@extends('layouts.app')

@section('title', 'Registrations for ' . $event->title)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4">
            <a href="{{ route('organizer.events.show', $event) }}" class="text-cyan-300 hover:text-cyan-200">
                Back to Event
            </a>
        </div>

        <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="ef-pill mb-3 inline-flex">Organizer Workspace</p>
                <h2 class="text-3xl font-semibold tracking-tight text-white">Registrations: {{ $event->title }}</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-300">
                    Review attendee activity, confirm pending entries, and open the check-in screen for on-site verification.
                </p>
            </div>

            <a
                href="{{ route('organizer.events.check-in', $event) }}"
                class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/30 bg-cyan-500/15 px-5 py-3 text-sm font-semibold text-cyan-100 shadow-lg shadow-cyan-950/30 transition hover:bg-cyan-500/25 hover:text-white"
            >
                Open Check-In Screen
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-4">
            <div class="ef-legacy-card rounded-3xl p-4 shadow">
                <span class="text-sm uppercase tracking-[0.3em] text-slate-400">Total</span>
                <span class="mt-2 block text-3xl font-bold text-white">{{ $registrations->total() }}</span>
            </div>
            <div class="ef-legacy-card rounded-3xl p-4 shadow">
                <span class="text-sm uppercase tracking-[0.3em] text-slate-400">Confirmed</span>
                <span class="mt-2 block text-3xl font-bold text-emerald-300">{{ $summary['confirmed'] ?? 0 }}</span>
            </div>
            <div class="ef-legacy-card rounded-3xl p-4 shadow">
                <span class="text-sm uppercase tracking-[0.3em] text-slate-400">Pending</span>
                <span class="mt-2 block text-3xl font-bold text-amber-300">{{ $summary['pending'] ?? 0 }}</span>
            </div>
            <div class="ef-legacy-card rounded-3xl p-4 shadow">
                <span class="text-sm uppercase tracking-[0.3em] text-slate-400">Cancelled</span>
                <span class="mt-2 block text-3xl font-bold text-rose-300">{{ $summary['cancelled'] ?? 0 }}</span>
            </div>
        </div>

        <div class="ef-legacy-card overflow-hidden rounded-3xl shadow-sm">
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-[0.3em] text-slate-400">Attendee</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-[0.3em] text-slate-400">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-[0.3em] text-slate-400">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-[0.3em] text-slate-400">Registered At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-[0.3em] text-slate-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach($registrations as $registration)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-100">{{ $registration->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-300">{{ $registration->user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                        @if($registration->status === 'confirmed') bg-emerald-400/15 text-emerald-200 ring-1 ring-emerald-400/30
                                        @elseif($registration->status === 'pending') bg-amber-400/15 text-amber-200 ring-1 ring-amber-400/30
                                        @else bg-rose-400/15 text-rose-200 ring-1 ring-rose-400/30
                                        @endif">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-300">{{ $registration->registered_at->format('M d, Y h:i A') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($registration->status === 'confirmed')
                                    <a href="{{ route('registrations.verify', $registration) }}" class="mr-3 text-cyan-300 hover:text-cyan-200" target="_blank">Verify QR</a>
                                    @endif
                                    @if($registration->status === 'pending')
                                    <form action="{{ route('organizer.registrations.confirm', $registration) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="mr-3 text-emerald-300 hover:text-emerald-200">Confirm</button>
                                    </form>
                                    @endif
                                    @if($registration->status !== 'cancelled')
                                    <form action="{{ route('organizer.registrations.cancel', $registration) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-rose-300 hover:text-rose-200">Cancel</button>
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
            </div>
        </div>
    </div>
</div>
@endsection
