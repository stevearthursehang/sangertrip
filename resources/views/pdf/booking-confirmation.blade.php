<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            background-color: #4CAF50;
            color: white;
            padding: 8px;
            margin-bottom: 10px;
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
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PasangTrip Tour & Guide</h1>
        <h2>Booking Confirmation</h2>
    </div>

    <div class="section">
        <div class="section-title">Booking Information</div>
        <table>
            <tr>
                <th width="30%">Booking Reference</th>
                <td>{{ $reservation->booking_reference }}</td>
            </tr>
            <tr>
                <th>Booking Date</th>
                <td>{{ $reservation->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($reservation->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Guest Information</div>
        <table>
            <tr>
                <th width="30%">Name</th>
                <td>{{ $reservation->guest->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $reservation->guest->email }}</td>
            </tr>
            <tr>
                <th>Number of Guests</th>
                <td>{{ $reservation->guest_count }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Trip Details</div>
        <table>
            <tr>
                <th width="30%">Location</th>
                <td>{{ $reservation->location->name }}</td>
            </tr>
            <tr>
                <th>Type</th>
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
    </div>

    @if($reservation->reservationGuides->count() > 0)
    <div class="section">
        <div class="section-title">Guide Services</div>
        <table>
            <thead>
                <tr>
                    <th>Guide Name</th>
                    <th>License Type</th>
                    <th width="20%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservation->reservationGuides as $rg)
                <tr>
                    <td>{{ $rg->guide->user->name }}</td>
                    <td>{{ ucfirst($rg->guide->license_type) }}</td>
                    <td>Rp {{ number_format($rg->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($reservation->hotelBookings->count() > 0)
    <div class="section">
        <div class="section-title">Hotel Accommodations</div>
        <table>
            <thead>
                <tr>
                    <th>Hotel Name</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Rooms</th>
                    <th width="20%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservation->hotelBookings as $hb)
                <tr>
                    <td>{{ $hb->hotel->name }}</td>
                    <td>{{ $hb->check_in->format('d M Y') }}</td>
                    <td>{{ $hb->check_out->format('d M Y') }}</td>
                    <td>{{ $hb->rooms_count }}</td>
                    <td>Rp {{ number_format($hb->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($reservation->reservationPorters->count() > 0)
    <div class="section">
        <div class="section-title">Porter Services</div>
        <table>
            <thead>
                <tr>
                    <th>Porter Name</th>
                    <th width="20%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservation->reservationPorters as $rp)
                <tr>
                    <td>{{ $rp->porter->name }}</td>
                    <td>Rp {{ number_format($rp->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($reservation->reservationBoats->count() > 0)
    <div class="section">
        <div class="section-title">Boat Services</div>
        <table>
            <thead>
                <tr>
                    <th>Boat Name</th>
                    <th>Owner</th>
                    <th>Capacity</th>
                    <th>Days</th>
                    <th width="20%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservation->reservationBoats as $rb)
                <tr>
                    <td>{{ $rb->boat->boat_name }}</td>
                    <td>{{ $rb->boat->owner_name }}</td>
                    <td>{{ $rb->boat->capacity }} persons</td>
                    <td>{{ $rb->days }}</td>
                    <td>Rp {{ number_format($rb->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Payment Summary</div>
        <table>
            <tr class="total-row">
                <th>Total Amount</th>
                <td style="text-align: right;">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Thank you for choosing PasangTrip Tour & Guide</p>
        <p>For inquiries, please contact us at info@pasangtrip.com</p>
        <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
    </div>
</body>
</html>