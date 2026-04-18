@extends('layouts.app')

@section('title', 'Admin Dashboard - EventFlow')

@section('content')
<div class="ef-container py-10">
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <span class="ef-pill">Admin Overview</span>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white">Platform health at a glance</h1>
            <p class="mt-2 max-w-2xl text-slate-300">Keep an eye on event volume, user growth, and registration states from a single control surface.</p>
        </div>
        <a href="{{ route('admin.reports.download') }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-slate-950/20 transition hover:-translate-y-0.5">
            Download PDF Report
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Total Events</h3>
                <p class="mt-2 text-4xl font-bold text-cyan-600">{{ $stats['total_events'] }}</p>
            </div>
        </div>

        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Total Users</h3>
                <p class="mt-2 text-4xl font-bold text-emerald-600">{{ $stats['total_users'] }}</p>
            </div>
        </div>

        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Total Registrations</h3>
                <p class="mt-2 text-4xl font-bold text-sky-600">{{ $stats['total_registrations'] }}</p>
            </div>
        </div>

        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Confirmed</h3>
                <p class="mt-2 text-4xl font-bold text-emerald-600">{{ $stats['confirmed_registrations'] }}</p>
            </div>
        </div>

        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Pending</h3>
                <p class="mt-2 text-4xl font-bold text-amber-600">{{ $stats['pending_registrations'] }}</p>
            </div>
        </div>

        <div class="ef-stat">
            <div class="p-6">
                <h3 class="text-lg font-medium text-slate-500">Cancelled</h3>
                <p class="mt-2 text-4xl font-bold text-rose-600">{{ $stats['cancelled_registrations'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
