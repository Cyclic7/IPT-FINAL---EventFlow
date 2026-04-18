<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Event Report - {{ $event->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; color: #3b82f6; }
        .summary { margin: 20px 0; padding: 15px; background: #f3f4f6; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #e5e7eb; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">EventFlow - Event Report</h1>
        <h2>{{ $event->title }}</h2>
    </div>

    <div class="summary">
        <h3>Event Summary</h3>
        <table>
            <tr>
                <td><strong>Total Registrations:</strong></td>
                <td>{{ $summary['total'] ?? $registrations->count() }}</td>
            </tr>
            <tr>
                <td><strong>Confirmed:</strong></td>
                <td>{{ $summary['confirmed'] ?? $registrations->where('status', 'confirmed')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Pending:</strong></td>
                <td>{{ $summary['pending'] ?? $registrations->where('status', 'pending')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Cancelled:</strong></td>
                <td>{{ $summary['cancelled'] ?? $registrations->where('status', 'cancelled')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Capacity:</strong></td>
                <td>{{ $event->max_capacity }} ({{ $event->confirmedRegistrationsCount() }} filled)</td>
            </tr>
        </table>
    </div>

    <h3>Attendee List</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $reg)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $reg->user->name }}</td>
                <td>{{ $reg->user->email }}</td>
                <td>{{ ucfirst($reg->status) }}</td>
                <td>{{ $reg->registered_at->format('M d, Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Report generated on {{ now()->format('F d, Y H:i:s') }}</p>
    </div>
</body>
</html>
