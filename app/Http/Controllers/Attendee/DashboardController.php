<?php

namespace App\Http\Controllers\Attendee;

use App\Http\Controllers\Controller;
use App\Models\Registration;

class DashboardController extends Controller
{
    /**
     * Display attendee dashboard with their registrations.
     */
    public function index()
    {
        $registrations = Registration::where('user_id', auth()->id())
            ->with('event')
            ->latest('registered_at')
            ->paginate(10);

        return view('attendee.dashboard', compact('registrations'));
    }
}
