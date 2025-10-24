<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2196F3;
            padding-bottom: 10px;
        }
        .invoice-info {
            margin-bottom: 20px;
        }
        .invoice-info table {
            width: 100%;
        }
        .invoice-info td {
            padding: 5px;
        }
        .section-title {
            background-color: #2196F3;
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
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 20px;
            float: right;
            width: 40%;
        }
        .total-row {
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            clear: both;
            margin-top: 50px;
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
        <h2>INVOICE</h2>
    </div>

    <div class="invoice-info">
        <table>
            <tr>
                <td width="50%">
                    <strong>Invoice To:</strong><br>
                    {{ $reservation->guest->name }}<br>
                    {{ $reservation->guest->email }}
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Invoice #:</strong> INV-{{ $reservation->id }}<br>
                    <strong>Date:</strong> {{ now()->format('d M Y') }}<br>
                    <strong>Booking Ref:</strong> {{ $reservation->booking_reference }}
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Invoice Details</div>
    
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th width="15%" class="text-right">Quantity</th>
                <th width="20%" class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservation->reservationGuides as $rg)
            <tr>
                <td>Guide Service - {{ $rg->guide->user->name }}</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp {{ number_format($rg->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            @foreach($reservation->hotelBookings as $hb)
            <tr>
                <td>Hotel - {{ $hb->hotel->name }} ({{ $hb->rooms_count }} room(s))</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp {{ number_format($hb->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            @foreach($reservation->reservationPorters as $rp)
            <tr>
                <td>Porter Service - {{ $rp->porter->name }}</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp {{ number_format($rp->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            @foreach($reservation->reservationBoats as $rb)
            <tr>
                <td>Boat Service - {{ $rb->boat->boat_name }} ({{ $rb->days }} days)</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp {{ number_format($rb->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <table>
            <tr>
                <th>Subtotal</th>
                <td class="text-right">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <th>Total Amount</th>
                <td class="text-right">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    @if($reservation->payments->where('status', 'paid')->count() > 0)
    <div style="clear: both; margin-top: 20px;">
        <div class="section-title">Payment History</div>
        <table>
            <thead>
                <tr>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th width="20%" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservation->payments->where('status', 'paid') as $payment)
                <tr>
                    <td>{{ $payment->updated_at->format('d M Y H:i') }}</td>
                    <td>{{ ucfirst($payment->payment_method) }}</td>
                    <td>{{ ucfirst($payment->status) }}</td>
                    <td class="text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>PasangTrip Tour & Guide | Email: info@pasangtrip.com</p>
        <p>&copy; {{ date('Y') }} PasangTrip Tour & Guide. All rights reserved.</p>
    </div>
</body>
</html>