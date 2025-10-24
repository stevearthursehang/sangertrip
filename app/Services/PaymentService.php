<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\PaymentAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentService
{
    public function __construct()
    {
        // Configure Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    /**
     * Create payment and get Midtrans snap token
     */
    public function createPayment(Reservation $reservation): array
    {
        try {
            // Create payment record
            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'amount' => $reservation->total_amount,
                'payment_method' => 'midtrans',
                'status' => 'pending',
            ]);

            // Prepare transaction details for Midtrans
            $transactionDetails = [
                'order_id' => $payment->id . '-' . time(),
                'gross_amount' => (int) $reservation->total_amount,
            ];

            // Customer details
            $customerDetails = [
                'first_name' => $reservation->guest->name,
                'email' => $reservation->guest->email,
            ];

            // Item details
            $itemDetails = $this->prepareItemDetails($reservation);

            // Midtrans transaction parameters
            $params = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'enabled_payments' => [
                    'credit_card', 'bca_va', 'bni_va', 'bri_va', 
                    'permata_va', 'other_va', 'gopay', 'shopeepay'
                ],
            ];

            // Get snap token from Midtrans
            $snapToken = Snap::getSnapToken($params);

            // Update payment with external reference
            $payment->update([
                'external_ref' => $transactionDetails['order_id'],
            ]);

            return [
                'success' => true,
                'payment_id' => $payment->id,
                'snap_token' => $snapToken,
                'order_id' => $transactionDetails['order_id'],
            ];

        } catch (\Exception $e) {
            Log::error('Payment creation failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to create payment: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Prepare item details for Midtrans
     */
    private function prepareItemDetails(Reservation $reservation): array
    {
        $items = [];

        // Guide fees
        foreach ($reservation->reservationGuides as $reservationGuide) {
            $items[] = [
                'id' => 'guide-' . $reservationGuide->guide_id,
                'price' => (int) $reservationGuide->price,
                'quantity' => 1,
                'name' => 'Guide Service - ' . $reservationGuide->guide->user->name,
            ];
        }

        // Hotel bookings
        foreach ($reservation->hotelBookings as $hotelBooking) {
            $items[] = [
                'id' => 'hotel-' . $hotelBooking->hotel_id,
                'price' => (int) $hotelBooking->total_price,
                'quantity' => 1,
                'name' => 'Hotel - ' . $hotelBooking->hotel->name,
            ];
        }

        // Porter fees
        foreach ($reservation->reservationPorters as $reservationPorter) {
            $items[] = [
                'id' => 'porter-' . $reservationPorter->porter_id,
                'price' => (int) $reservationPorter->price,
                'quantity' => 1,
                'name' => 'Porter Service',
            ];
        }

        // Boat fees
        foreach ($reservation->reservationBoats as $reservationBoat) {
            $items[] = [
                'id' => 'boat-' . $reservationBoat->boat_id,
                'price' => (int) $reservationBoat->price,
                'quantity' => 1,
                'name' => 'Boat - ' . $reservationBoat->boat->boat_name,
            ];
        }

        return $items;
    }

    /**
     * Handle Midtrans payment notification/callback
     */
    public function handleNotification(array $notificationData): array
    {
        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $orderId = $notification->order_id;

            // Find payment by external reference
            $payment = Payment::where('external_ref', $orderId)->first();

            if (!$payment) {
                return [
                    'success' => false,
                    'message' => 'Payment not found',
                ];
            }

            // Handle different transaction statuses
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->updatePaymentStatus($payment, 'paid');
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->updatePaymentStatus($payment, 'paid');
            } elseif ($transactionStatus == 'pending') {
                $this->updatePaymentStatus($payment, 'pending');
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $this->updatePaymentStatus($payment, 'failed');
            }

            return [
                'success' => true,
                'message' => 'Notification processed',
            ];

        } catch (\Exception $e) {
            Log::error('Payment notification handling failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to process notification: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Update payment status and related reservation
     */
    public function updatePaymentStatus(Payment $payment, string $status): bool
    {
        return DB::transaction(function () use ($payment, $status) {
            // Update payment status
            $payment->update(['status' => $status]);

            // If payment is successful, update reservation status and allocate payment
            if ($status === 'paid') {
                $payment->reservation->update(['status' => 'paid']);
                $this->allocatePayment($payment);
            }

            // If payment failed, update reservation status
            if ($status === 'failed') {
                $payment->reservation->update(['status' => 'pending']);
            }

            return true;
        });
    }

    /**
     * Allocate payment to different entities (guides, hotels, etc.)
     */
    private function allocatePayment(Payment $payment): void
    {
        $reservation = $payment->reservation;

        // Allocate to guides
        foreach ($reservation->reservationGuides as $reservationGuide) {
            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'reservation_id' => $reservation->id,
                'entity_type' => 'guide',
                'entity_id' => $reservationGuide->guide_id,
                'amount' => $reservationGuide->price,
                'status' => 'pending',
            ]);
        }

        // Allocate to hotels
        foreach ($reservation->hotelBookings as $hotelBooking) {
            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'reservation_id' => $reservation->id,
                'entity_type' => 'hotel',
                'entity_id' => $hotelBooking->hotel_id,
                'amount' => $hotelBooking->total_price,
                'status' => 'pending',
            ]);
        }

        // Allocate to porters
        foreach ($reservation->reservationPorters as $reservationPorter) {
            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'reservation_id' => $reservation->id,
                'entity_type' => 'porter',
                'entity_id' => $reservationPorter->porter_id,
                'amount' => $reservationPorter->price,
                'status' => 'pending',
            ]);
        }

        // Allocate to boats
        foreach ($reservation->reservationBoats as $reservationBoat) {
            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'reservation_id' => $reservation->id,
                'entity_type' => 'boat',
                'entity_id' => $reservationBoat->boat_id,
                'amount' => $reservationBoat->price,
                'status' => 'pending',
            ]);
        }
    }

    /**
     * Mark payment allocation as paid
     */
    public function markAllocationAsPaid(PaymentAllocation $allocation): bool
    {
        return $allocation->update(['status' => 'paid']);
    }

    /**
     * Get payment summary for reservation
     */
    public function getPaymentSummary(Reservation $reservation): array
    {
        $payments = $reservation->payments;
        
        $totalPaid = $payments->where('status', 'paid')->sum('amount');
        $totalPending = $payments->where('status', 'pending')->sum('amount');
        $totalFailed = $payments->where('status', 'failed')->sum('amount');

        return [
            'total_amount' => $reservation->total_amount,
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'total_failed' => $totalFailed,
            'remaining' => $reservation->total_amount - $totalPaid,
            'is_fully_paid' => $totalPaid >= $reservation->total_amount,
        ];
    }
}