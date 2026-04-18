<?php

namespace App\Observers;

use App\Models\Registration;
use App\Models\ActivityLog;
use App\Jobs\SendRegistrationConfirmation;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Auth;

class RegistrationObserver
{
    protected QrCodeService $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Handle the Registration "created" event.
     */
    public function created(Registration $registration): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'subject_type' => Registration::class,
            'subject_id' => $registration->id,
            'description' => "Registration #{$registration->id} created.",
        ]);

        // Send confirmation email (pending status)
        SendRegistrationConfirmation::dispatch($registration);
    }

    /**
     * Handle the Registration "updated" event.
     */
    public function updated(Registration $registration): void
    {
        if ($registration->wasChanged('status') && $registration->status === 'confirmed') {
            // Generate QR code and update without triggering observer again.
            $this->qrCodeService->ensureStoredForRegistration($registration);

            // Re-send confirmation with QR code
            SendRegistrationConfirmation::dispatch($registration);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'subject_type' => Registration::class,
            'subject_id' => $registration->id,
            'description' => "Registration #{$registration->id} updated. Status: {$registration->status}",
        ]);
    }
}
