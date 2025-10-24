<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Guide;
use App\Models\HotelRoomType;
use App\Models\HotelRate;
use App\Models\HotelAvailability;
use App\Models\Porter;
use App\Models\Boat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationPricingService
{
    /**
     * Calculate total price for a reservation
     */
    public function calculateTotal(Reservation $reservation): float
    {
        $total = 0;

        // Calculate guide costs
        $total += $this->calculateGuideCosts($reservation);

        // Calculate hotel costs
        $total += $this->calculateHotelCosts($reservation);

        // Calculate porter costs
        $total += $this->calculatePorterCosts($reservation);

        // Calculate boat costs
        $total += $this->calculateBoatCosts($reservation);

        return $total;
    }

    /**
     * Calculate guide costs including services
     */
    private function calculateGuideCosts(Reservation $reservation): float
    {
        $total = 0;

        foreach ($reservation->reservationGuides as $reservationGuide) {
            $total += $reservationGuide->price;

            foreach ($reservationGuide->reservationGuideServices as $service) {
                $total += $service->price;
            }
        }

        return $total;
    }

    /**
     * Calculate hotel costs based on dates and rates
     */
    private function calculateHotelCosts(Reservation $reservation): float
    {
        $total = 0;

        foreach ($reservation->hotelBookings as $booking) {
            $total += $booking->price;
        }

        return $total;
    }

    /**
     * Calculate porter costs
     */
    private function calculatePorterCosts(Reservation $reservation): float
    {
        $total = 0;

        foreach ($reservation->reservationPorters as $reservationPorter) {
            $total += $reservationPorter->price;
        }

        return $total;
    }

    /**
     * Calculate boat costs
     */
    private function calculateBoatCosts(Reservation $reservation): float
    {
        $total = 0;

        foreach ($reservation->reservationBoats as $reservationBoat) {
            $total += $reservationBoat->price;
        }

        return $total;
    }

    /**
     * Get available guides for a reservation
     */
    public function getAvailableGuides(Reservation $reservation): \Illuminate\Database\Eloquent\Collection
    {
        return Guide::where('is_verified', true)
            ->where('max_guests', '>=', $reservation->guest_count)
            ->get();
    }

    /**
     * Get available hotels for dates
     */
    public function getAvailableHotels(Reservation $reservation): \Illuminate\Database\Eloquent\Collection
    {
        return \App\Models\Hotel::where('is_verified', true)->get();
    }

    /**
     * Get available porters
     */
    public function getAvailablePorters(): \Illuminate\Database\Eloquent\Collection
    {
        return Porter::all();
    }

    /**
     * Get available boats for location type
     */
    public function getAvailableBoats(Reservation $reservation): \Illuminate\Database\Eloquent\Collection
    {
        return Boat::where('is_verified', true)
            ->where('capacity', '>=', $reservation->guest_count)
            ->get();
    }

    /**
     * Calculate hotel price for specific dates
     */
    public function calculateHotelPrice(HotelRoomType $roomType, Carbon $checkIn, Carbon $checkOut): float
    {
        $total = 0;
        $currentDate = $checkIn->copy();

        while ($currentDate < $checkOut) {
            $rate = HotelRate::where('room_type_id', $roomType->id)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->first();

            $price = $rate ? $rate->price : $roomType->base_price;
            $total += $price;

            $currentDate->addDay();
        }

        return $total;
    }

    /**
     * Check availability for hotel room
     */
    public function checkHotelAvailability(HotelRoomType $roomType, Carbon $checkIn, Carbon $checkOut): bool
    {
        $currentDate = $checkIn->copy();

        while ($currentDate < $checkOut) {
            $availability = HotelAvailability::where('room_type_id', $roomType->id)
                ->where('date', $currentDate->format('Y-m-d'))
                ->first();

            if (!$availability || $availability->available_rooms <= 0) {
                return false;
            }

            $currentDate->addDay();
        }

        return true;
    }

    /**
     * Generate booking reference
     */
    public function generateBookingReference(): string
    {
        do {
            $reference = 'BK-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
        } while (Reservation::where('booking_reference', $reference)->exists());

        return $reference;
    }
}
