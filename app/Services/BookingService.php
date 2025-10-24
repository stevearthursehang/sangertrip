<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Guide;
use App\Models\Hotel;
use App\Models\Boat;
use App\Models\Porter;
use App\Models\Location;
use App\Models\ReservationGuide;
use App\Models\ReservationPorter;
use App\Models\ReservationBoat;
use App\Models\HotelBooking;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingService
{
    /**
     * Generate unique booking reference number
     */
    public function generateBookingReference(): string
    {
        $prefix = 'PT';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));
        
        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Calculate total booking amount
     */
    public function calculateTotalAmount(array $bookingData): float
    {
        $total = 0;
        $days = 1;
        
        // Calculate days if dates provided
        if (isset($bookingData['start_date']) && isset($bookingData['end_date'])) {
            $startDate = Carbon::parse($bookingData['start_date']);
            $endDate = Carbon::parse($bookingData['end_date']);
            $days = $startDate->diffInDays($endDate) + 1;
        }

        // Guide fees
        if (isset($bookingData['guides']) && is_array($bookingData['guides'])) {
            foreach ($bookingData['guides'] as $guideId) {
                $guide = Guide::find($guideId);
                if ($guide) {
                    $total += $guide->price_per_group;
                }
            }
        }

        // Hotel fees
        if (isset($bookingData['hotel_bookings']) && is_array($bookingData['hotel_bookings'])) {
            foreach ($bookingData['hotel_bookings'] as $hotelBooking) {
                $total += $hotelBooking['total_price'] ?? 0;
            }
        }

        // Porter fees (if guest count > 4)
        if (isset($bookingData['guest_count']) && $bookingData['guest_count'] > 4) {
            if (isset($bookingData['porters']) && is_array($bookingData['porters'])) {
                foreach ($bookingData['porters'] as $porterId) {
                    $porter = Porter::find($porterId);
                    if ($porter) {
                        $total += $porter->daily_rate * $days;
                    }
                }
            }
        }

        // Boat fees (for diving locations)
        if (isset($bookingData['boats']) && is_array($bookingData['boats'])) {
            foreach ($bookingData['boats'] as $boatId) {
                $boat = Boat::find($boatId);
                if ($boat) {
                    $total += $boat->price_per_day * $days;
                }
            }
        }

        return $total;
    }

    /**
     * Check guide availability for given dates
     */
    public function checkGuideAvailability(int $guideId, Carbon $startDate, Carbon $endDate): bool
    {
        $conflictingBookings = ReservationGuide::where('guide_id', $guideId)
            ->whereHas('reservation', function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function ($q2) use ($startDate, $endDate) {
                          $q2->where('start_date', '<=', $startDate)
                             ->where('end_date', '>=', $endDate);
                      });
                })
                ->whereIn('status', ['confirmed', 'paid']);
            })
            ->exists();

        return !$conflictingBookings;
    }

    /**
     * Check hotel room availability
     */
    public function checkHotelAvailability(int $hotelId, Carbon $startDate, Carbon $endDate, int $roomsNeeded): bool
    {
        $hotel = Hotel::with('roomTypes')->find($hotelId);
        
        if (!$hotel) {
            return false;
        }

        $totalAvailableRooms = $hotel->roomTypes->sum('available_rooms');

        $bookedRooms = HotelBooking::where('hotel_id', $hotelId)
            ->whereHas('reservation', function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('check_in', [$startDate, $endDate])
                      ->orWhereBetween('check_out', [$startDate, $endDate])
                      ->orWhere(function ($q2) use ($startDate, $endDate) {
                          $q2->where('check_in', '<=', $startDate)
                             ->where('check_out', '>=', $endDate);
                      });
                })
                ->whereIn('status', ['confirmed', 'paid']);
            })
            ->sum('rooms_count');

        return ($totalAvailableRooms - $bookedRooms) >= $roomsNeeded;
    }

    /**
     * Check boat availability
     */
    public function checkBoatAvailability(int $boatId, Carbon $startDate, Carbon $endDate): bool
    {
        $conflictingBookings = ReservationBoat::where('boat_id', $boatId)
            ->whereHas('reservation', function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function ($q2) use ($startDate, $endDate) {
                          $q2->where('start_date', '<=', $startDate)
                             ->where('end_date', '>=', $endDate);
                      });
                })
                ->whereIn('status', ['confirmed', 'paid']);
            })
            ->exists();

        return !$conflictingBookings;
    }

    /**
     * Create a complete booking with all related entities
     */
    public function createBooking(array $bookingData): Reservation
    {
        return DB::transaction(function () use ($bookingData) {
            // Generate booking reference
            $bookingReference = $this->generateBookingReference();

            // Calculate total amount
            $totalAmount = $this->calculateTotalAmount($bookingData);

            // Create reservation
            $reservation = Reservation::create([
                'guest_id' => $bookingData['guest_id'],
                'location_id' => $bookingData['location_id'],
                'guest_count' => $bookingData['guest_count'],
                'start_date' => $bookingData['start_date'],
                'end_date' => $bookingData['end_date'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'booking_reference' => $bookingReference,
            ]);

            // Assign guides
            if (isset($bookingData['guides']) && is_array($bookingData['guides'])) {
                foreach ($bookingData['guides'] as $guideId) {
                    $guide = Guide::find($guideId);
                    if ($guide) {
                        ReservationGuide::create([
                            'reservation_id' => $reservation->id,
                            'guide_id' => $guideId,
                            'price' => $guide->price_per_group,
                        ]);
                    }
                }
            }

            // Calculate days
            $days = $reservation->start_date->diffInDays($reservation->end_date) + 1;

            // Assign porters (if needed)
            if ($bookingData['guest_count'] > 4 && isset($bookingData['porters'])) {
                foreach ($bookingData['porters'] as $porterId) {
                    $porter = Porter::find($porterId);
                    if ($porter) {
                        ReservationPorter::create([
                            'reservation_id' => $reservation->id,
                            'porter_id' => $porterId,
                            'days' => $days,
                            'price' => $porter->daily_rate * $days,
                        ]);
                    }
                }
            }

            // Assign boats (for diving locations)
            if (isset($bookingData['boats']) && is_array($bookingData['boats'])) {
                foreach ($bookingData['boats'] as $boatId) {
                    $boat = Boat::find($boatId);
                    if ($boat) {
                        ReservationBoat::create([
                            'reservation_id' => $reservation->id,
                            'boat_id' => $boatId,
                            'days' => $days,
                            'price' => $boat->price_per_day * $days,
                        ]);
                    }
                }
            }

            // Create hotel bookings
            if (isset($bookingData['hotel_bookings']) && is_array($bookingData['hotel_bookings'])) {
                foreach ($bookingData['hotel_bookings'] as $hotelBooking) {
                    HotelBooking::create([
                        'reservation_id' => $reservation->id,
                        'hotel_id' => $hotelBooking['hotel_id'],
                        'room_type_id' => $hotelBooking['room_type_id'],
                        'rooms_count' => $hotelBooking['rooms_count'],
                        'check_in' => $hotelBooking['check_in'],
                        'check_out' => $hotelBooking['check_out'],
                        'total_price' => $hotelBooking['total_price'],
                    ]);
                }
            }

            return $reservation->fresh();
        });
    }

    /**
     * Update reservation status
     */
    public function updateReservationStatus(Reservation $reservation, string $status): bool
    {
        $validStatuses = ['pending', 'confirmed', 'paid', 'cancelled', 'completed'];
        
        if (!in_array($status, $validStatuses)) {
            return false;
        }

        return $reservation->update(['status' => $status]);
    }

    /**
     * Cancel reservation
     */
    public function cancelReservation(Reservation $reservation, string $reason = null): bool
    {
        return DB::transaction(function () use ($reservation, $reason) {
            // Update reservation status
            $reservation->update([
                'status' => 'cancelled',
            ]);

            // Log cancellation reason if provided
            if ($reason) {
                activity()
                    ->performedOn($reservation)
                    ->withProperties(['reason' => $reason])
                    ->log('Reservation cancelled');
            }

            return true;
        });
    }

    /**
     * Get available guides for location and dates
     */
    public function getAvailableGuides(int $locationId, Carbon $startDate, Carbon $endDate): \Illuminate\Database\Eloquent\Collection
    {
        $location = Location::find($locationId);
        
        if (!$location) {
            return collect();
        }

        // Get all verified guides
        $guides = Guide::where('is_verified', true)
            ->whereHas('services', function ($query) use ($location) {
                $query->where('location_type', $location->type);
            })
            ->get();

        // Filter by availability
        return $guides->filter(function ($guide) use ($startDate, $endDate) {
            return $this->checkGuideAvailability($guide->id, $startDate, $endDate);
        });
    }
}