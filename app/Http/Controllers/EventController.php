<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\EventService;
use App\Services\QrCodeService;

class EventController extends Controller
{
    /**
     * Display a listing of upcoming events with available slots.
     */
    public function index(EventService $eventService, QrCodeService $qrCodeService)
    {
        $events = $eventService->getUpcomingEventsWithAvailableSlots();
        $registrationQrCodes = collect();

        if (auth()->check()) {
            $confirmedRegistrations = auth()->user()->registrations()
                ->with('event')
                ->where('status', 'confirmed')
                ->get()
                ->keyBy('event_id');

            $registrationQrCodes = $confirmedRegistrations->mapWithKeys(function ($registration) use ($qrCodeService) {
                $qrCodeService->ensureStoredForRegistration($registration);

                return [
                    $registration->event_id => [
                        'registration' => $registration,
                        'qrCodeDataUri' => $qrCodeService->getDataUriForRegistration($registration, 180),
                    ],
                ];
            });
        }

        return view('events.index', compact('events', 'registrationQrCodes'));
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $event->load('organizer', 'category');
        $availableSlots = $event->max_capacity - $event->confirmedRegistrationsCount();
        return view('events.show', compact('event', 'availableSlots'));
    }
}
