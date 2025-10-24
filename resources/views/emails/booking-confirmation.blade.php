<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Confirmation</title>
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
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .booking-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Booking Confirmation</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $reservation->guest->name }},</p>
            
            <p>Thank you for booking with PasangTrip! Your booking has been confirmed.</p>
            
            <div class="booking-details">
                <h3>Booking Details</h3>
                <table>
                    <tr>
                        <th>Booking Reference:</th>
                        <td><strong>{{ $reservation->booking_reference }}</strong></td>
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
                    <tr>
                        <th>Number of Guests:</th>
                        <td>{{ $reservation->guest_count }}</td>
                    </tr>
                    <tr>
                        <th>Total Amount:</th>
                        <td><strong>Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span style="color: #4CAF50;">{{ ucfirst($reservation->status) }}</span></td>
                    </tr>
                </table>
            </div>

            @if($reservation->reservationGuides->count() > 0)
            <div class="booking-details">
                <h3>Assigned Guides</h3>
                <ul>
                    @foreach($reservation->reservationGuides as $rg)
                    <li>{{ $rg->guide->user->name }} - Rp {{ number_format($rg->price, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($reservation->hotelBookings->count() > 0)
            <div class="booking-details">
                <h3>Hotel Bookings</h3>
                <ul>
                    @foreach($reservation->hotelBookings as $hb)
                    <li>{{ $hb->hotel->name }} - {{ $hb->rooms_count }} room(s) - Rp {{ number_format($hb->total_price, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <p>Please find the detailed booking confirmation attached to this email.</p>
            
            <p>If you have any questions, please don't hesitate to contact us.</p>
            
            <p>Best regards,<br>
            <strong>PasangTrip Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
        </div>
    </div>
</body>
</html>