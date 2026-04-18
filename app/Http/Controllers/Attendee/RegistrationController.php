<?php

namespace App\Http\Controllers\Attendee;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Http\Requests\RegistrationStoreRequest;
use App\Services\PdfService;
use App\Services\QrCodeService;

class RegistrationController extends Controller
{
    /**
     * Display a listing of user's registrations.
     */
    public function index()
    {
        $registrations = auth()->user()->registrations()
            ->with('event')
            ->latest('registered_at')
            ->paginate(10);
        return view('attendee.registrations.index', compact('registrations'));
    }

    /**
     * Store a newly created registration.
     */
    public function store(RegistrationStoreRequest $request)
    {
        $event = Event::findOrFail($request->event_id);

        if (! $event->hasAvailableSlots()) {
            return back()->with('error', 'No slots available.');
        }

        $existing = Registration::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Already registered.');
        }

        Registration::create([
            'event_id' => $event->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'registered_at' => now(),
        ]);

        return redirect()->route('attendee.registrations.index')
            ->with('success', 'Registration pending confirmation.');
    }

    /**
     * Display the specified registration.
     */
    public function show(Registration $registration, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $registration);

        $qrCodeDataUri = null;

        if ($registration->status === 'confirmed') {
            $qrCodeService->ensureStoredForRegistration($registration);
            $registration->refresh();
            $qrCodeDataUri = $qrCodeService->getDataUriForRegistration($registration, 300);
        }

        return view('attendee.registrations.show', compact('registration', 'qrCodeDataUri'));
    }

    /**
     * Remove the specified registration.
     */
    public function destroy(Registration $registration)
    {
        $this->authorize('delete', $registration);
        $registration->delete();
        return redirect()->route('attendee.registrations.index')
            ->with('success', 'Registration cancelled.');
    }

    /**
     * Download registration confirmation PDF.
     */
    public function downloadPdf(Registration $registration, PdfService $pdfService, QrCodeService $qrCodeService)
    {
        $this->authorize('view', $registration);

        if ($registration->status !== 'confirmed') {
            abort(403, 'PDF only available for confirmed registrations.');
        }

        $qrCodeService->ensureStoredForRegistration($registration);
        $registration->refresh();

        $path = $pdfService->generateRegistrationConfirmation($registration);
        return response()->download(storage_path("app/public/{$path}"));
    }
}
