<?php

namespace App\Services;

use App\Models\Registration;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class QrCodeService
{
    public function payloadForRegistration(Registration $registration): string
    {
        return $this->verificationUrl($registration);
    }

    public function verificationUrl(Registration $registration): string
    {
        return route('registrations.verify', $registration->id);
    }

    /**
     * Generate QR code SVG for a registration and return relative path.
     *
     * @param Registration $registration
     * @return string
     */
    public function generateForRegistration(Registration $registration): string
    {
        $payload = $this->payloadForRegistration($registration);
        $filename = "registration_{$registration->id}.svg";
        $path = "qrcodes/{$filename}";

        $qrImage = QrCode::format('svg')->size(300)->margin(1)->generate($payload);
        Storage::disk('public')->put($path, $qrImage);

        return $path;
    }

    /**
     * Ensure a confirmed registration has a stored QR asset and return its path.
     */
    public function ensureStoredForRegistration(Registration $registration): ?string
    {
        if ($registration->status !== 'confirmed') {
            return null;
        }

        if ($registration->qr_code_path && Storage::disk('public')->exists($registration->qr_code_path)) {
            return $registration->qr_code_path;
        }

        $path = $this->generateForRegistration($registration);
        $registration->qr_code_path = $path;
        $registration->saveQuietly();

        return $path;
    }

    /**
     * Get a data URI encoded QR code for inline embedding in email/PDF.
     *
     * @param Registration $registration
     * @return string
     */
    public function getDataUriForRegistration(Registration $registration, int $size = 200): string
    {
        $payload = $this->payloadForRegistration($registration);
        $qrImage = QrCode::format('svg')->size($size)->margin(1)->generate($payload);

        return 'data:image/svg+xml;base64,'.base64_encode($qrImage);
    }
}
