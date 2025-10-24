<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Guest Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #FF9800;
            padding-bottom: 10px;
        }
        .alert {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .section-title {
            background-color: #FF9800;
            color: white;
            padding: 8px;
            margin-bottom: 10px;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            width: 30%;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PasangTrip Tour & Guide</h1>
        <h2>Guest Details for Emergency Contact</h2>
    </div>

    <div class="alert">
        <strong>CONFIDENTIAL INFORMATION</strong><br>
        This document contains guest information for emergency contact purposes only.
    </div>

    <div class="section-title">Guest Information</div>
    <table>
        <tr>
            <th>Full Name</th>
            <td>{{ $reservation->guest->name }}</td>
        </tr>
        <tr>
            <th>Email Address</th>
            <td>{{ $reservation->guest->email }}</td>
        </tr>
        <tr>
            <th>Number of Guests</th>
            <td>{{ $reservation->guest_count }} person(s)</td>
        </tr>
    </table>

    <div class="section-title">Trip Information</div>
    <table>
        <tr>
            <th>Booking Reference</th>
            <td>{{ $reservation->booking_reference }}</td>
        </tr>
        <tr>
            <th>Destination</th>
            <td>{{ $reservation->location->name }}</td>
        </tr>
        <tr>
            <th>Location Type</th>
            <td>{{ ucfirst($reservation->location->type) }}</td>
        </tr>
        <tr>
            <th>Start Date</th>
            <td>{{ $reservation->start_date->format('d M Y') }}</td>
        </tr>
        <tr>
            <th>End Date</th>
            <td>{{ $reservation->end_date->format('d M Y') }}</td>
        </tr>
        <tr>
            <th>Duration</th>
            <td>{{ $reservation->start_date->diffInDays($reservation->end_date) + 1 }} days</td>
        </tr>
    </table>

    @if($reservation->reservationGuides->count() > 0)
    <div class="section-title">Assigned Guides</div>
    <table>
        <thead>
            <tr>
                <th>Guide Name</th>
                <th>License Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservation->reservationGuides as $rg)
            <tr>
                <td>{{ $rg->guide->user->name }}</td>
                <td>{{ ucfirst($rg->guide->license_type) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="section-title">Emergency Contact</div>
    <table>
        <tr>
            <th>PasangTrip Office</th>
            <td>+62 XXX XXXX XXXX</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>emergency@pasangtrip.com</td>
        </tr>
    </table>

    <div class="footer">
        <p><strong>Note:</strong> This information is provided for emergency contact purposes only.</p>
        <p>Please keep this document confidential and secure.</p>
        <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
    </div>
</body>
</html>