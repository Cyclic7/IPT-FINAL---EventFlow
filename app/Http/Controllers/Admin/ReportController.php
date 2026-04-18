<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ReportService;
use App\Services\UserService;

class ReportController extends Controller
{
    /**
     * Display reports index.
     */
    public function index(ReportService $reportService, UserService $userService)
    {
        $topEvents = $reportService->getTopEventsByRegistrations(5);
        $multiAttendees = $userService->getAttendeesWithMultipleRegistrations();
        $reports = Report::with('generator')->latest()->paginate(10);

        return view('admin.reports.index', compact('topEvents', 'multiAttendees', 'reports'));
    }
}
