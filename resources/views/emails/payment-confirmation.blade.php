<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Confirmation</title>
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
            background-color: #2196F3;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .payment-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #2196F3;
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
        .success-badge {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Payment Received</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $reservation->guest->name }},</p>
            
            <p>We have successfully received your payment for booking <strong>{{ $reservation->booking_reference }}</strong>.</p>
            
            <div class="payment-details">
                <h3>Payment Details</h3>
                <table>
                    <tr>
                        <th>Payment ID:</th>
                        <td>{{ $payment->id }}</td>
                    </tr>
                    <tr>
                        <th>Amount Paid:</th>
                        <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Payment Method:</th>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                    </tr>
                    <tr>
                        <th>Payment Date:</th>
                        <td>{{ $payment->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="success-badge">{{ ucfirst($payment->status) }}</span></td>
                    </tr>
                </table>
            </div>

            <div class="payment-details">
                <h3>Booking Summary</h3>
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
                        <th>Travel Dates:</th>
                        <td>{{ $reservation->start_date->format('d M Y') }} - {{ $reservation->end_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Total Booking Amount:</th>
                        <td>Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
            
            <p>Your invoice is attached to this email for your records.</p>
            
            <p>Thank you for choosing PasangTrip. We look forward to serving you!</p>
            
            <p>Best regards,<br>
            <strong>PasangTrip Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
        </div>
    </div>
</body>
</html>