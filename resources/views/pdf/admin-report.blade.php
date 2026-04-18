<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; color: #3b82f6; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #e5e7eb; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">EventFlow - Admin Dashboard Report</h1>
        <p>Generated on {{ now()->format('F d, Y H:i:s') }}</p>
    </div>

    <h3>Platform Statistics</h3>
    <table>
        <tr>
            <td><strong>Total Events:</strong></td>
            <td>{{ $stats['total_events'] }}</td>
        </tr>
        <tr>
            <td><strong>Total Users:</strong></td>
            <td>{{ $stats['total_users'] }}</td>
        </tr>
        <tr>
            <td><strong>Total Registrations:</strong></td>
            <td>{{ $stats['total_registrations'] }}</td>
        </tr>
        <tr>
            <td><strong>Confirmed Registrations:</strong></td>
            <td>{{ $stats['confirmed_registrations'] }}</td>
        </tr>
        <tr>
            <td><strong>Pending Registrations:</strong></td>
            <td>{{ $stats['pending_registrations'] }}</td>
        </tr>
        <tr>
            <td><strong>Cancelled Registrations:</strong></td>
            <td>{{ $stats['cancelled_registrations'] }}</td>
        </tr>
    </table>

    @if(isset($stats['events_by_status']))
    <h3>Events by Status</h3>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stats['events_by_status'] as $status => $count)
            <tr>
                <td>{{ ucfirst($status) }}</td>
                <td>{{ $count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>This is an automatically generated report from EventFlow.</p>
    </div>
</body>
</html>
