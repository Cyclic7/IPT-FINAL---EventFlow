<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display registrations for an event.
     */
    public function index(Event $event, RegistrationService $registrationService)
    {
        $this->authorize('update', $event);
        $registrations = $event->registrations()->with('user')->latest()->paginate(20);
        $summary = $registrationService->getRegistrationSummaryByEvent($event->id);
        return view('organizer.registrations.index', compact('event', 'registrations', 'summary'));
    }

    /**
     * Show and process the organizer check-in screen for an event.
     */
    public function checkIn(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $result = null;
        $scanInput = $request->string('scan_input')->trim()->value();
        $errorMessage = null;

        if ($request->isMethod('post')) {
            $request->validate([
                'scan_input' => ['required', 'string', 'max:500'],
            ]);

            $registrationId = $this->extractRegistrationId($scanInput);

            if (! $registrationId) {
                $errorMessage = 'Enter a registration ID or paste a QR verification link from EventFlow.';
            } else {
                $registration = Registration::with('user', 'event')->find($registrationId);

                if (! $registration) {
                    $errorMessage = 'No registration was found for the scanned code.';
                } elseif ($registration->event_id !== $event->id) {
                    $errorMessage = 'That QR code belongs to a different event and cannot be used here.';
                } else {
                    $result = $registration;
                }
            }
        }

        return view('organizer.events.check-in', [
            'event' => $event,
            'result' => $result,
            'scanInput' => $scanInput,
            'errorMessage' => $errorMessage,
            'recentConfirmed' => $this->recentConfirmedRegistrations($event),
        ]);
    }

    /**
     * Confirm a registration.
     */
    public function confirm(Registration $registration)
    {
        $this->authorize('update', $registration);
        $registration->update(['status' => 'confirmed']);
        return back()->with('success', 'Registration confirmed.');
    }

    /**
     * Cancel a registration.
     */
    public function cancel(Registration $registration)
    {
        $this->authorize('update', $registration);
        $registration->update(['status' => 'cancelled']);
        return back()->with('success', 'Registration cancelled.');
    }

    protected function extractRegistrationId(?string $value): ?int
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);

        if (ctype_digit($value)) {
            return (int) $value;
        }

        if (preg_match('/eventflow-registration:(\d+)/i', $value, $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('~/verify/(\d+)~', $value, $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('/registration_(\d+)\.(svg|png)$/', $value, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    protected function recentConfirmedRegistrations(Event $event)
    {
        return $event->registrations()
            ->with('user')
            ->where('status', 'confirmed')
            ->latest('registered_at')
            ->limit(5)
            ->get();
    }
}
