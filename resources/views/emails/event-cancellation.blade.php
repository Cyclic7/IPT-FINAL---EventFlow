<!DOCTYPE html>
<html>
<head>
    <title>Event Cancellation Notice</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #ef4444; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Event Cancellation Notice</h1>
        </div>
        <div class="content">
            <p>Dear {{ $registration->user->name }},</p>

            <p>We regret to inform you that the event <strong>{{ $registration->event->title }}</strong> scheduled for
                {{ $registration->event->start_date->format('F d, Y') }} at {{ $registration->event->start_date->format('h:i A') }}
                has been cancelled.</p>

            <p>We apologize for any inconvenience this may cause.</p>

            <p>If you have any questions, please contact the event organizer.</p>
        </div>
        <div class="footer">
            <p>Thank you for understanding.</p>
            <p>© {{ date('Y') }} EventFlow. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
