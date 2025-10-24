<?php

namespace App\Http\Controllers;

use App\Services\MidtransPaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    protected MidtransPaymentService $paymentService;

    public function __construct(MidtransPaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Handle Midtrans payment notification
     */
    public function handleNotification(Request $request): JsonResponse
    {
        try {
            $notification = $request->all();

            Log::info('Midtrans notification received', [
                'order_id' => $notification['order_id'] ?? null,
                'transaction_status' => $notification['transaction_status'] ?? null,
                'payment_type' => $notification['payment_type'] ?? null,
            ]);

            // Find payment by order_id
            $orderId = $notification['order_id'];
            $payment = \App\Models\Payment::where('external_ref', $orderId)->first();

            if (!$payment) {
                Log::error('Payment not found for order_id: ' . $orderId);
                return response()->json(['status' => 'error'], 404);
            }

            $result = $this->paymentService->handleNotification($notification);

            if ($result) {
                // Trigger booking flow service for status updates
                if (in_array($notification['transaction_status'], ['settlement', 'capture'])) {
                    $bookingFlowService = app(\App\Services\BookingFlowService::class);
                    $bookingFlowService->handlePaymentSuccess($payment);
                } elseif (in_array($notification['transaction_status'], ['deny', 'cancel', 'expire'])) {
                    $bookingFlowService = app(\App\Services\BookingFlowService::class);
                    $bookingFlowService->handlePaymentFailure($payment);
                }

                return response()->json(['status' => 'success']);
            } else {
                Log::error('Failed to process payment notification');
                return response()->json(['status' => 'error'], 400);
            }

        } catch (\Exception $e) {
            Log::error('Webhook processing error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Handle payment finish redirect
     */
    public function paymentFinish(Request $request): JsonResponse
    {
        $orderId = $request->get('order_id');
        $statusCode = $request->get('status_code');

        Log::info('Payment finish redirect', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
        ]);

        // You can redirect to a success page or return JSON response
        return response()->json([
            'status' => 'success',
            'order_id' => $orderId,
            'message' => 'Payment completed successfully',
        ]);
    }

    /**
     * Handle payment unfinish redirect
     */
    public function paymentUnfinish(Request $request): JsonResponse
    {
        $orderId = $request->get('order_id');

        Log::info('Payment unfinish redirect', [
            'order_id' => $orderId,
        ]);

        return response()->json([
            'status' => 'pending',
            'order_id' => $orderId,
            'message' => 'Payment is still in progress',
        ]);
    }

    /**
     * Handle payment error redirect
     */
    public function paymentError(Request $request): JsonResponse
    {
        $orderId = $request->get('order_id');
        $statusCode = $request->get('status_code');

        Log::error('Payment error redirect', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
        ]);

        return response()->json([
            'status' => 'error',
            'order_id' => $orderId,
            'message' => 'Payment failed',
        ], 400);
    }
}
