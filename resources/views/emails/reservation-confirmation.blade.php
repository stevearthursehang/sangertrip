<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px; }
        .content { padding: 20px 0; }
        .details { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .total { font-size: 18px; font-weight: bold; color: #28a745; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 12px; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Reservation Confirmed!</h1>
            <p>Booking Reference: <strong>{{ $reservation->booking_reference }}</strong></p>
        </div>

        <div class="content">
            <h2>Dear {{ $guest->name }},</h2>
            <p>Your reservation has been confirmed. Here are the details:</p>

            <div class="details">
                <h3>Trip Details</h3>
                <p><strong>Location:</strong> {{ $location->name }}</p>
                <p><strong>Duration:</strong> {{ \Carbon\Carbon::parse($reservation->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($reservation->end_date)->format('M d, Y') }}</p>
                <p><strong>Guests:</strong> {{ $reservation->guest_count }}</p>
                <p><strong>Status:</strong> {{ ucfirst($reservation->status) }}</p>
            </div>

            <div class="details">
                <h3>Services Included</h3>
                @if($reservation->reservationGuides->count() > 0)
                    <p><strong>Guide:</strong> {{ $reservation->reservationGuides->first()->guide->user->name }}</p>
                @endif
                @if($reservation->hotelBookings->count() > 0)
                    <p><strong>Hotel:</strong> {{ $reservation->hotelBookings->first()->roomType->hotel->name }}</p>
                @endif
                @if($reservation->reservationPorters->count() > 0)
                    <p><strong>Porter:</strong> {{ $reservation->reservationPorters->first()->porter->name }}</p>
                @endif
                @if($reservation->reservationBoats->count() > 0)
                    <p><strong>Boat:</strong> {{ $reservation->reservationBoats->first()->boat->boat_name ?? $reservation->reservationBoats->first()->boat->owner_name }}</p>
                @endif
            </div>

            <div class="total">
                <p>Total Amount: Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</p>
            </div>

            <p>Please keep this email for your records. A detailed PDF is attached to this email.</p>

            <p>If you have any questions, please contact us at support@pasangtrip.com</p>
        </div>

        <div class="footer">
            <p>Thank you for choosing PasangTrip!</p>
            <p>&copy; 2025 PasangTrip. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
