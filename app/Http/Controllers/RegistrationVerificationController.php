<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\QrCodeService;

class RegistrationVerificationController extends Controller
{
    /**
     * Display registration verification page (used for QR code scanning).
     */
    public function show($id, QrCodeService $qrCodeService)
    {
        $registration = Registration::with(['event.organizer', 'event.category', 'user'])->findOrFail($id);
        $verificationUrl = $qrCodeService->verificationUrl($registration);
        $qrCodeDataUri = $qrCodeService->getDataUriForRegistration($registration, 280);
        $event = $registration->event;
        $availableSlots = max($event->max_capacity - $event->confirmedRegistrationsCount(), 0);

        return view('verification.show', compact('registration', 'verificationUrl', 'qrCodeDataUri', 'event', 'availableSlots'));
    }
}
