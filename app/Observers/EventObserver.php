<?php

namespace App\Observers;

use App\Models\Event;
use App\Models\ActivityLog;
use App\Jobs\SendEventCancellationNotifications;
use Illuminate\Support\Facades\Auth;

class EventObserver
{
    /**
     * Handle the Event "created" event.
     */
    public function created(Event $event): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'subject_type' => Event::class,
            'subject_id' => $event->id,
            'description' => "Event '{$event->title}' created.",
        ]);
    }

    /**
     * Handle the Event "updated" event.
     */
    public function updated(Event $event): void
    {
        if ($event->isDirty('status') && $event->status === 'cancelled') {
            // Dispatch job to send cancellation emails to confirmed registrants
            SendEventCancellationNotifications::dispatch($event);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'subject_type' => Event::class,
            'subject_id' => $event->id,
            'description' => "Event '{$event->title}' updated. Status: {$event->status}",
        ]);
    }

    /**
     * Handle the Event "deleted" event.
     */
    public function deleted(Event $event): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'subject_type' => Event::class,
            'subject_id' => $event->id,
            'description' => "Event '{$event->title}' soft-deleted.",
        ]);
    }
}
