<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Registration;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Generate registration confirmation PDF and return path.
     *
     * @param Registration $registration
     * @return string File path relative to storage disk
     */
    public function generateRegistrationConfirmation(Registration $registration): string
    {
        $data = [
            'registration' => $registration->load('event', 'user'),
            'qrCodeDataUri' => (new QrCodeService())->getDataUriForRegistration($registration),
            'verificationUrl' => route('registrations.verify', $registration->id),
        ];

        $pdf = Pdf::loadView('pdf.registration-confirmation', $data);
        $filename = "registration_{$registration->id}_confirmation.pdf";
        $path = "pdfs/registrations/{$filename}";

        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    /**
     * Generate event report PDF and return path.
     *
     * @param Event $event
     * @param array $summary
     * @return string File path relative to storage disk
     */
    public function generateEventReport(Event $event, array $summary): string
    {
        $data = [
            'event' => $event,
            'summary' => $summary,
            'registrations' => $event->registrations()->with('user')->get(),
        ];

        $pdf = Pdf::loadView('pdf.event-report', $data);
        $filename = "event_{$event->id}_report_" . now()->format('YmdHis') . ".pdf";
        $path = "pdfs/reports/{$filename}";

        Storage::disk('public')->put($path, $pdf->output());

        \App\Models\Report::create([
            'generated_by' => auth()->id(),
            'report_type' => 'event_summary',
            'file_path' => $path,
        ]);

        return $path;
    }

    /**
     * Generate admin dashboard report PDF.
     *
     * @param array $stats
     * @return string File path relative to storage disk
     */
    public function generateAdminReport(array $stats): string
    {
        $pdf = Pdf::loadView('pdf.admin-report', compact('stats'));
        $filename = "admin_report_" . now()->format('YmdHis') . ".pdf";
        $path = "pdfs/reports/{$filename}";

        Storage::disk('public')->put($path, $pdf->output());

        \App\Models\Report::create([
            'generated_by' => auth()->id(),
            'report_type' => 'admin_dashboard',
            'file_path' => $path,
        ]);

        return $path;
    }
}
