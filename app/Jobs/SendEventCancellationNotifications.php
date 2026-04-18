<?php

namespace App\Jobs;

use App\Mail\EventCancellationNotice;
use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEventCancellationNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Event $event)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $registrations = $this->event->registrations()
            ->where('status', 'confirmed')
            ->with('user')
            ->get();

        foreach ($registrations as $registration) {
            Mail::to($registration->user->email)
                ->queue(new EventCancellationNotice($registration));
        }
    }
}
