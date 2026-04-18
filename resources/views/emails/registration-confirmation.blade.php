<!DOCTYPE html>
<html>
<head>
    <title>Registration Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #3b82f6; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .qr-code { text-align: center; margin: 20px 0; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Registration Confirmation</h1>
        </div>
        <div class="content">
            <p>Dear {{ $registration->user->name }},</p>

            <p>Your registration for <strong>{{ $registration->event->title }}</strong> has been
                <strong>{{ $registration->status }}</strong>.</p>

            <h3>Event Details:</h3>
            <ul>
                <li><strong>Date:</strong> {{ $registration->event->start_date->format('F d, Y') }} at {{ $registration->event->start_date->format('h:i A') }}</li>
                <li><strong>Location:</strong> {{ $registration->event->location }}</li>
                <li><strong>Registration ID:</strong> #{{ $registration->id }}</li>
            </ul>

            @if($registration->status === 'confirmed')
            <div class="qr-code">
                <h4>Your Check-in QR Code</h4>
                <img src="{{ $qrCodeDataUri }}" alt="QR Code" style="max-width: 200px;">
                <p>Present this QR code at the event entrance for quick check-in.</p>
                <p>Verification link: <a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a></p>
            </div>
            @endif

            <p>You can view your registration details anytime by visiting your dashboard.</p>
        </div>
        <div class="footer">
            <p>Thank you for using EventFlow!</p>
            <p>© {{ date('Y') }} EventFlow. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
