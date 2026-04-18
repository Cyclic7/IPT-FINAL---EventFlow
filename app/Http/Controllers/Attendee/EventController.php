<?php

namespace App\Http\Controllers\Attendee;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\EventService;

class EventController extends Controller
{
    /**
     * Display a listing of available events.
     */
    public function index(EventService $eventService)
    {
        $events = $eventService->getUpcomingEventsWithAvailableSlots();
        return view('attendee.events.index', compact('events'));
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $availableSlots = $event->max_capacity - $event->confirmedRegistrationsCount();
        return view('attendee.events.show', compact('event', 'availableSlots'));
    }
}
