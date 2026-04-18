<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use App\Services\PdfService;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with summary statistics.
     */
    public function index()
    {
        $stats = [
            'total_events' => Event::count(),
            'total_users' => User::count(),
            'total_registrations' => Registration::count(),
            'confirmed_registrations' => Registration::where('status', 'confirmed')->count(),
            'cancelled_registrations' => Registration::where('status', 'cancelled')->count(),
            'pending_registrations' => Registration::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Generate and download PDF report of admin dashboard.
     */
    public function downloadReport(PdfService $pdfService)
    {
        $stats = [
            'total_events' => Event::count(),
            'total_users' => User::count(),
            'total_registrations' => Registration::count(),
            'confirmed_registrations' => Registration::where('status', 'confirmed')->count(),
            'cancelled_registrations' => Registration::where('status', 'cancelled')->count(),
            'pending_registrations' => Registration::where('status', 'pending')->count(),
            'events_by_status' => Event::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
        ];

        $path = $pdfService->generateAdminReport($stats);
        return response()->download(storage_path("app/public/{$path}"));
    }
}
