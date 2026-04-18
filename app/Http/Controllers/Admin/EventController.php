<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventStoreRequest;
use App\Http\Requests\EventUpdateRequest;
use App\Models\Event;
use App\Models\User;
use App\Services\ImageService;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['category', 'organizer'])
            ->latest('start_date')
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $organizers = User::role('organizer')->orderBy('name')->get();

        return view('admin.events.create', compact('organizers'));
    }

    public function store(EventStoreRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['organizer_id'] = $request->integer('organizer_id') ?: auth()->id();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $imageService->uploadEventCover($request->file('cover_image'));
        }

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Event created.');
    }

    public function show(Event $event)
    {
        $event->load(['category', 'organizer', 'registrations.user']);
        $registrationSummary = $event->registrations
            ->groupBy('status')
            ->map->count();

        return view('admin.events.show', compact('event', 'registrationSummary'));
    }

    public function edit(Event $event)
    {
        $organizers = User::role('organizer')->orderBy('name')->get();

        return view('admin.events.edit', compact('event', 'organizers'));
    }

    public function update(EventUpdateRequest $request, Event $event, ImageService $imageService)
    {
        $data = $request->validated();
        $data['organizer_id'] = $request->integer('organizer_id') ?: $event->organizer_id;

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                $imageService->delete($event->cover_image);
            }

            $data['cover_image'] = $imageService->uploadEventCover($request->file('cover_image'));
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event, ImageService $imageService)
    {
        if ($event->cover_image) {
            $imageService->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}
