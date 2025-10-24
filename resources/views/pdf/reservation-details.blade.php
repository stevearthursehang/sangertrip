<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Details - {{ $reservation->booking_reference }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; line-height: 1.4; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .section { margin-bottom: 20px; }
        .section h3 { background: #f0f0f0; padding: 5px; margin: 0 0 10px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .total { font-size: 16px; font-weight: bold; text-align: right; margin-top: 10px; }
        .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #333; font-size: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PasangTrip Reservation Details</h1>
        <h2>Booking Reference: {{ $reservation->booking_reference }}</h2>
    </div>

    <div class="section">
        <h3>Guest Information</h3>
        <table>
            <tr><th>Name</th><td>{{ $guest->name }}</td></tr>
            <tr><th>Email</th><td>{{ $guest->email }}</td></tr>
            <tr><th>Phone</th><td>{{ $guest->phone ?? 'Not provided' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Trip Details</h3>
        <table>
            <tr><th>Location</th><td>{{ $location->name }}</td></tr>
            <tr><th>Start Date</th><td>{{ \Carbon\Carbon::parse($reservation->start_date)->format('l, F d, Y') }}</td></tr>
            <tr><th>End Date</th><td>{{ \Carbon\Carbon::parse($reservation->end_date)->format('l, F d, Y') }}</td></tr>
            <tr><th>Duration</th><td>{{ \Carbon\Carbon::parse($reservation->start_date)->diffInDays(\Carbon\Carbon::parse($reservation->end_date)) }} days</td></tr>
            <tr><th>Number of Guests</th><td>{{ $reservation->guest_count }}</td></tr>
            <tr><th>Status</th><td>{{ ucfirst($reservation->status) }}</td></tr>
        </table>
    </div>

    @if($reservation->reservationGuides->count() > 0)
    <div class="section">
        <h3>Guide Services</h3>
        <table>
            <tr><th>Guide Name</th><th>License</th><th>Price</th></tr>
            @foreach($reservation->reservationGuides as $reservationGuide)
            <tr>
                <td>{{ $reservationGuide->guide->user->name }}</td>
                <td>{{ $reservationGuide->guide->license_number }}</td>
                <td>Rp {{ number_format($reservationGuide->price, 0, ',', '.') }}</td>
            </tr>
            @if($reservationGuide->reservationGuideServices->count() > 0)
                @foreach($reservationGuide->reservationGuideServices as $service)
                <tr>
                    <td colspan="2">└─ {{ $service->guideService->name }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @endif
            @endforeach
        </table>
    </div>
    @endif

    @if($reservation->hotelBookings->count() > 0)
    <div class="section">
        <h3>Hotel Accommodation</h3>
        <table>
            <tr><th>Hotel</th><th>Room Type</th><th>Check-in</th><th>Check-out</th><th>Price</th></tr>
            @foreach($reservation->hotelBookings as $booking)
            <tr>
                <td>{{ $booking->roomType->hotel->name }}</td>
                <td>{{ $booking->roomType->name }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                <td>Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    @if($reservation->reservationPorters->count() > 0)
    <div class="section">
        <h3>Porter Services</h3>
        <table>
            <tr><th>Porter Name</th><th>Price</th></tr>
            @foreach($reservation->reservationPorters as $reservationPorter)
            <tr>
                <td>{{ $reservationPorter->porter->name }}</td>
                <td>Rp {{ number_format($reservationPorter->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    @if($reservation->reservationBoats->count() > 0)
    <div class="section">
        <h3>Boat Services</h3>
        <table>
            <tr><th>Boat</th><th>Capacity</th><th>Price</th></tr>
            @foreach($reservation->reservationBoats as $reservationBoat)
            <tr>
                <td>{{ $reservationBoat->boat->boat_name ?? $reservationBoat->boat->owner_name }}</td>
                <td>{{ $reservationBoat->boat->capacity }} persons</td>
                <td>Rp {{ number_format($reservationBoat->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    <div class="total">
        Total Amount: Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}
    </div>

    <div class="footer">
        <p>This document was generated on {{ now()->format('F d, Y \a\t H:i') }}</p>
        <p>PasangTrip - Your Trusted Travel Partner</p>
    </div>
</body>
</html>
