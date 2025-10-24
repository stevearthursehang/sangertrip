<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Payment;
use App\Models\GuestProfile;
use App\Mail\ReservationConfirmation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BookingFlowService
{
    protected ReservationPricingService $pricingService;
    protected MidtransPaymentService $paymentService;

    public function __construct(
        ReservationPricingService $pricingService,
        MidtransPaymentService $paymentService
    ) {
        $this->pricingService = $pricingService;
        $this->paymentService = $paymentService;
    }

    /**
     * Create a new reservation with booking reference
     */
    public function createReservation(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $reservation = Reservation::create([
                'guest_id' => $data['guest_id'],
                'location_id' => $data['location_id'],
                'guest_count' => $data['guest_count'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => 'draft',
                'booking_reference' => $this->pricingService->generateBookingReference(),
            ]);

            // Calculate initial total (will be updated when services are added)
            $reservation->update(['total_amount' => 0]);

            Log::info('Reservation created', [
                'reservation_id' => $reservation->id,
                'booking_reference' => $reservation->booking_reference
            ]);

            return $reservation;
        });
    }

    /**
     * Add guide to reservation
     */
    public function addGuideToReservation(Reservation $reservation, int $guideId, array $serviceIds = []): void
    {
        DB::transaction(function () use ($reservation, $guideId, $serviceIds) {
            $guide = \App\Models\Guide::findOrFail($guideId);

            // Calculate guide price based on guest count and duration
            $days = \Carbon\Carbon::parse($reservation->start_date)->diffInDays(\Carbon\Carbon::parse($reservation->end_date));
            $guidePrice = $guide->base_price * $days;

            $reservationGuide = $reservation->reservationGuides()->create([
                'guide_id' => $guideId,
                'price' => $guidePrice,
            ]);

            // Add guide services
            foreach ($serviceIds as $serviceId) {
                $service = \App\Models\GuideService::findOrFail($serviceId);
                $reservationGuide->reservationGuideServices()->create([
                    'guide_service_id' => $serviceId,
                    'price' => $service->price,
                ]);
            }

            $this->updateReservationTotal($reservation);
        });
    }

    /**
     * Add hotel booking to reservation
     */
    public function addHotelToReservation(Reservation $reservation, int $roomTypeId, string $checkIn, string $checkOut): void
    {
        DB::transaction(function () use ($reservation, $roomTypeId, $checkIn, $checkOut) {
            $roomType = \App\Models\HotelRoomType::findOrFail($roomTypeId);

            $checkInDate = \Carbon\Carbon::parse($checkIn);
            $checkOutDate = \Carbon\Carbon::parse($checkOut);

            $price = $this->pricingService->calculateHotelPrice($roomType, $checkInDate, $checkOutDate);

            $reservation->hotelBookings()->create([
                'room_type_id' => $roomTypeId,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'price' => $price,
            ]);

            $this->updateReservationTotal($reservation);
        });
    }

    /**
     * Add porter to reservation
     */
    public function addPorterToReservation(Reservation $reservation, int $porterId): void
    {
        DB::transaction(function () use ($reservation, $porterId) {
            $porter = \App\Models\Porter::findOrFail($porterId);

            $reservation->reservationPorters()->create([
                'porter_id' => $porterId,
                'price' => $porter->price,
            ]);

            $this->updateReservationTotal($reservation);
        });
    }

    /**
     * Add boat to reservation
     */
    public function addBoatToReservation(Reservation $reservation, int $boatId): void
    {
        DB::transaction(function () use ($reservation, $boatId) {
            $boat = \App\Models\Boat::findOrFail($boatId);

            $reservation->reservationBoats()->create([
                'boat_id' => $boatId,
                'price' => $boat->price,
            ]);

            $this->updateReservationTotal($reservation);
        });
    }

    /**
     * Update reservation total amount
     */
    public function updateReservationTotal(Reservation $reservation): void
    {
        $total = $this->pricingService->calculateTotal($reservation);
        $reservation->update(['total_amount' => $total]);
    }

    /**
     * Confirm reservation and create payment
     */
    public function confirmReservation(Reservation $reservation): Payment
    {
        return DB::transaction(function () use ($reservation) {
            // Update status to confirmed
            $reservation->update(['status' => 'confirmed']);

            // Create payment record
            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'amount' => $reservation->total_amount,
                'payment_method' => 'midtrans',
                'status' => 'pending',
            ]);

            // Create Midtrans payment token
            $paymentToken = $this->paymentService->createPaymentToken($payment);

            // Update payment with external reference
            $payment->update(['external_ref' => $paymentToken['order_id']]);

            Log::info('Reservation confirmed and payment created', [
                'reservation_id' => $reservation->id,
                'payment_id' => $payment->id,
                'amount' => $payment->amount
            ]);

            return $payment;
        });
    }

    /**
     * Send confirmation email
     */
    public function sendConfirmationEmail(Reservation $reservation): void
    {
        try {
            Mail::to($reservation->guest->email)->send(new ReservationConfirmation($reservation));

            Log::info('Confirmation email sent', [
                'reservation_id' => $reservation->id,
                'email' => $reservation->guest->email
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send confirmation email', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle payment success
     */
    public function handlePaymentSuccess(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'paid']);
            $payment->reservation->update(['status' => 'paid']);

            // Send confirmation email
            $this->sendConfirmationEmail($payment->reservation);

            Log::info('Payment successful', [
                'payment_id' => $payment->id,
                'reservation_id' => $payment->reservation->id
            ]);
        });
    }

    /**
     * Handle payment failure
     */
    public function handlePaymentFailure(Payment $payment): void
    {
        $payment->update(['status' => 'failed']);
        $payment->reservation->update(['status' => 'cancelled']);

        Log::info('Payment failed', [
            'payment_id' => $payment->id,
            'reservation_id' => $payment->reservation->id
        ]);
    }

    /**
     * Cancel reservation
     */
    public function cancelReservation(Reservation $reservation, string $reason = null): void
    {
        DB::transaction(function () use ($reservation, $reason) {
            $reservation->update(['status' => 'cancelled']);

            // Cancel any pending payments
            foreach ($reservation->payments as $payment) {
                if ($payment->status === 'pending') {
                    $payment->update(['status' => 'cancelled']);
                    $this->paymentService->cancelPayment($payment);
                }
            }

            Log::info('Reservation cancelled', [
                'reservation_id' => $reservation->id,
                'reason' => $reason
            ]);
        });
    }

    /**
     * Create or find guest profile
     */
    public function createOrFindGuest(array $guestData): GuestProfile
    {
        // Try to find existing guest by email
        $guest = GuestProfile::whereHas('user', function ($query) use ($guestData) {
            $query->where('email', $guestData['email']);
        })->first();

        if ($guest) {
            return $guest;
        }

        // Create new user and guest profile
        $user = \App\Models\User::create([
            'name' => $guestData['name'],
            'email' => $guestData['email'],
            'password' => bcrypt('password123'), // Default password
        ]);

        return GuestProfile::create([
            'user_id' => $user->id,
            'full_name' => $guestData['name'],
            'emergency_contact' => $guestData['phone'],
        ]);
    }

    /**
     * Validate reservation data
     */
    public function validateReservationData(array $data): array
    {
        $errors = [];

        // Check dates
        $startDate = \Carbon\Carbon::parse($data['start_date']);
        $endDate = \Carbon\Carbon::parse($data['end_date']);

        if ($startDate->isPast() && !$startDate->isToday()) {
            $errors[] = 'Start date cannot be in the past';
        }

        if ($endDate->lte($startDate)) {
            $errors[] = 'End date must be after start date';
        }

        // Check guest count
        if ($data['guest_count'] < 1) {
            $errors[] = 'Guest count must be at least 1';
        }

        // Check location exists
        $location = \App\Models\Location::find($data['location_id']);
        if (!$location) {
            $errors[] = 'Invalid location selected';
        }

        // Check guest exists
        $guest = GuestProfile::find($data['guest_id']);
        if (!$guest) {
            $errors[] = 'Invalid guest selected';
        }

        return $errors;
    }
}
