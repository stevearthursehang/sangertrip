<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Services\PdfService;
use App\Mail\PaymentConfirmation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    protected PdfService $pdfService;

    public function __construct(PaymentService $paymentService, PdfService $pdfService)
    {
        $this->paymentService = $paymentService;
        $this->pdfService = $pdfService;
    }

    /**
     * Create payment and get snap token
     */
    public function createPayment(Request $request, $bookingReference)
    {
        $reservation = Reservation::where('booking_reference', $bookingReference)->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        $result = $this->paymentService->createPayment($reservation);

        return response()->json($result);
    }

    /**
     * Handle Midtrans notification callback
     */
    public function notification(Request $request)
    {
        Log::info('Payment notification received', $request->all());

        $result = $this->paymentService->handleNotification($request->all());

        if ($result['success']) {
            // Get payment and send confirmation email if paid
            $orderId = $request->input('order_id');
            $payment = \App\Models\Payment::where('external_ref', $orderId)->first();

            if ($payment && $payment->status === 'paid') {
                // Generate invoice PDF
                $invoicePath = $this->pdfService->generateInvoicePdf($payment->reservation);

                // Send payment confirmation email
                Mail::to($payment->reservation->guest->email)
                    ->send(new PaymentConfirmation($payment, $invoicePath));
            }
        }

        return response()->json($result);
    }

    /**
     * Get payment status
     */
    public function status($bookingReference)
    {
        $reservation = Reservation::where('booking_reference', $bookingReference)
            ->with('payments')
            ->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        $summary = $this->paymentService->getPaymentSummary($reservation);

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }
}