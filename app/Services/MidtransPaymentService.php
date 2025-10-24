<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Reservation;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Illuminate\Support\Facades\Log;

class MidtransPaymentService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Create payment token for reservation
     */
    public function createPaymentToken(Reservation $reservation): array
    {
        $orderId = $reservation->booking_reference . '-' . time();

        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => $reservation->total_amount,
        ];

        $customerDetails = [
            'first_name' => $reservation->guest->name,
            'last_name' => '',
            'email' => $reservation->guest->email,
            'phone' => $reservation->guest->phone ?? '',
        ];

        $itemDetails = [];

        // Add guide costs
        if ($reservation->reservationGuides->count() > 0) {
            foreach ($reservation->reservationGuides as $guideBooking) {
                $itemDetails[] = [
                    'id' => 'guide-' . $guideBooking->id,
                    'price' => $guideBooking->price,
                    'quantity' => 1,
                    'name' => 'Guide Service - ' . $guideBooking->guide->name,
                ];
            }
        }

        // Add hotel costs
        if ($reservation->hotelBookings->count() > 0) {
            foreach ($reservation->hotelBookings as $hotelBooking) {
                $itemDetails[] = [
                    'id' => 'hotel-' . $hotelBooking->id,
                    'price' => $hotelBooking->price,
                    'quantity' => 1,
                    'name' => 'Hotel - ' . $hotelBooking->roomType->hotel->name . ' (' . $hotelBooking->roomType->name . ')',
                ];
            }
        }

        // Add porter costs
        if ($reservation->reservationPorters->count() > 0) {
            foreach ($reservation->reservationPorters as $porterBooking) {
                $itemDetails[] = [
                    'id' => 'porter-' . $porterBooking->id,
                    'price' => $porterBooking->price,
                    'quantity' => 1,
                    'name' => 'Porter Service - ' . $porterBooking->porter->name,
                ];
            }
        }

        // Add boat costs
        if ($reservation->reservationBoats->count() > 0) {
            foreach ($reservation->reservationBoats as $boatBooking) {
                $itemDetails[] = [
                    'id' => 'boat-' . $boatBooking->id,
                    'price' => $boatBooking->price,
                    'quantity' => 1,
                    'name' => 'Boat Service - ' . $boatBooking->boat->name,
                ];
            }
        }

        // If no specific items, add general reservation item
        if (empty($itemDetails)) {
            $itemDetails[] = [
                'id' => 'reservation-' . $reservation->id,
                'price' => $reservation->total_amount,
                'quantity' => 1,
                'name' => 'Tour Reservation - ' . $reservation->location->name,
            ];
        }

        $transaction = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($transaction);

            return [
                'success' => true,
                'snap_token' => $snapToken,
                'order_id' => $orderId,
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans payment creation failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle payment notification callback
     */
    public function handleNotification(array $notification): bool
    {
        try {
            $transaction = $notification['transaction_status'];
            $orderId = $notification['order_id'];
            $paymentType = $notification['payment_type'];
            $fraud = $notification['fraud_status'] ?? null;

            // Extract reservation ID from order_id (format: RSV-{id}-{timestamp})
            $parts = explode('-', $orderId);
            $reservationId = $parts[1];

            $payment = Payment::where('external_ref', $orderId)->first();

            if (!$payment) {
                Log::error('Payment not found for order_id: ' . $orderId);
                return false;
            }

            // Update payment status based on transaction status
            switch ($transaction) {
                case 'capture':
                    if ($fraud == 'challenge') {
                        $payment->status = 'pending';
                    } else if ($fraud == 'accept') {
                        $payment->status = 'completed';
                        $this->updateReservationStatus($payment->reservation);
                    }
                    break;
                case 'settlement':
                    $payment->status = 'completed';
                    $this->updateReservationStatus($payment->reservation);
                    break;
                case 'pending':
                    $payment->status = 'pending';
                    break;
                case 'deny':
                case 'cancel':
                case 'expire':
                    $payment->status = 'failed';
                    break;
                case 'refund':
                    $payment->status = 'refunded';
                    break;
                default:
                    Log::warning('Unknown transaction status: ' . $transaction);
                    return false;
            }

            $payment->payment_method = $paymentType;
            $payment->save();

            Log::info('Payment updated: ' . $payment->id . ' - Status: ' . $payment->status);
            return true;

        } catch (\Exception $e) {
            Log::error('Payment notification handling failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update reservation status based on payment
     */
    private function updateReservationStatus(Reservation $reservation): void
    {
        $totalPaid = $reservation->payments()->where('status', 'completed')->sum('amount');

        if ($totalPaid >= $reservation->total_amount) {
            $reservation->status = 'paid';
        } elseif ($totalPaid > 0) {
            $reservation->status = 'partial_paid';
        }

        $reservation->save();
    }

    /**
     * Check payment status
     */
    public function checkPaymentStatus(string $orderId): array
    {
        try {
            $status = Transaction::status($orderId);
            return [
                'success' => true,
                'status' => $status,
            ];
        } catch (\Exception $e) {
            Log::error('Payment status check failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Cancel payment
     */
    public function cancelPayment(string $orderId): array
    {
        try {
            $cancel = Transaction::cancel($orderId);
            return [
                'success' => true,
                'cancel' => $cancel,
            ];
        } catch (\Exception $e) {
            Log::error('Payment cancel failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
