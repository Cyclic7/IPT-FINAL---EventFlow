<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\PdfService;
use App\Services\RegistrationService;

class ReportController extends Controller
{
    /**
     * Display reports index.
     */
    public function index()
    {
        $events = Event::where('organizer_id', auth()->id())
            ->withCount('registrations')
            ->get();
        return view('organizer.reports.index', compact('events'));
    }

    /**
     * Generate and download event report PDF.
     */
    public function eventReport(Event $event, PdfService $pdfService, RegistrationService $registrationService)
    {
        $this->authorize('update', $event);
        $summary = $registrationService->getRegistrationSummaryByEvent($event->id);
        $path = $pdfService->generateEventReport($event, $summary->toArray());
        return response()->download(storage_path("app/public/{$path}"));
    }
}
