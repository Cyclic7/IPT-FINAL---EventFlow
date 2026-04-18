<!DOCTYPE html>
<html>
<head>
    <title>Welcome to EventFlow</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #10b981; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to EventFlow!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $user->name }},</p>

            <p>Thank you for registering with EventFlow! Your account has been successfully created.</p>

            <p>With EventFlow, you can:</p>
            <ul>
                <li>Browse and register for upcoming events</li>
                <li>Track your registrations</li>
                <li>Receive QR codes for quick check-in</li>
                <li>Download confirmation PDFs</li>
            </ul>

            <p>Get started by browsing events happening near you!</p>
        </div>
        <div class="footer">
            <p>We're excited to have you onboard!</p>
            <p>© {{ date('Y') }} EventFlow. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
