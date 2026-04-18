<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;

class DashboardController extends Controller
{
    /**
     * Display organizer dashboard with their events stats.
     */
    public function index()
    {
        $organizerId = auth()->id();
        $events = Event::where('organizer_id', $organizerId)
            ->withCount(['registrations as confirmed_count' => function ($q) {
                $q->where('status', 'confirmed');
            }])
            ->withCount(['registrations as pending_count' => function ($q) {
                $q->where('status', 'pending');
            }])
            ->latest()
            ->get();

        $totalEvents = $events->count();
        $totalRegistrations = $events->sum('confirmed_count');

        return view('organizer.dashboard', compact('events', 'totalEvents', 'totalRegistrations'));
    }
}
