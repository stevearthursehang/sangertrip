<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Guest Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #FF9800;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .guest-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #FF9800;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .alert {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            margin: 15px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Guest Arrival Notification</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $institution->name }},</p>
            
            <p>This is to inform you about an upcoming guest visit to your area.</p>
            
            <div class="alert">
                <strong>Important:</strong> Please be aware of the following guest details for emergency contact purposes.
            </div>
            
            <div class="guest-details">
                <h3>Guest Information</h3>
                <table>
                    <tr>
                        <th>Guest Name:</th>
                        <td>{{ $reservation->guest->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $reservation->guest->email }}</td>
                    </tr>
                    <tr>
                        <th>Number of Guests:</th>
                        <td>{{ $reservation->guest_count }}</td>
                    </tr>
                </table>
            </div>

            <div class="guest-details">
                <h3>Trip Details</h3>
                <table>
                    <tr>
                        <th>Booking Reference:</th>
                        <td>{{ $reservation->booking_reference }}</td>
                    </tr>
                    <tr>
                        <th>Location:</th>
                        <td>{{ $reservation->location->name }}</td>
                    </tr>
                    <tr>
                        <th>Start Date:</th>
                        <td>{{ $reservation->start_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>End Date:</th>
                        <td>{{ $reservation->end_date->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>

            @if($reservation->reservationGuides->count() > 0)
            <div class="guest-details">
                <h3>Assigned Guides</h3>
                <ul>
                    @foreach($reservation->reservationGuides as $rg)
                    <li>{{ $rg->guide->user->name }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <p>Detailed guest information is attached to this email.</p>
            
            <p>For any emergency or assistance, please contact our office.</p>
            
            <p>Best regards,<br>
            <strong>PasangTrip Tour & Guide</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
        </div>
    </div>
</body>
</html>