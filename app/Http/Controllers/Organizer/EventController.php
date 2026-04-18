<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventStoreRequest;
use App\Http\Requests\EventUpdateRequest;
use App\Models\Event;
use App\Services\ImageService;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('organizer_id', auth()->id())
            ->with('category')
            ->latest('start_date')
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        return view('organizer.events.create');
    }

    public function store(EventStoreRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['organizer_id'] = auth()->id();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $imageService->uploadEventCover($request->file('cover_image'));
        }

        Event::create($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event created.');
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);
        $event->load(['category', 'registrations.user']);
        $registrationSummary = $event->registrations
            ->groupBy('status')
            ->map->count();

        return view('organizer.events.show', compact('event', 'registrationSummary'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return view('organizer.events.edit', compact('event'));
    }

    public function update(EventUpdateRequest $request, Event $event, ImageService $imageService)
    {
        $this->authorize('update', $event);
        $data = $request->validated();

        unset($data['organizer_id']);

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                $imageService->delete($event->cover_image);
            }

            $data['cover_image'] = $imageService->uploadEventCover($request->file('cover_image'));
        }

        $event->update($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event, ImageService $imageService)
    {
        $this->authorize('delete', $event);

        if ($event->cover_image) {
            $imageService->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('organizer.events.index')->with('success', 'Event deleted.');
    }
}
