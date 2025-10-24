<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAllocation extends Model
{
    protected $fillable = [
        'payment_id',
        'reservation_id',
        'reservation_guide_id',
        'hotel_booking_id',
        'reservation_boat_id',
        'reservation_porter_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function reservationGuide(): BelongsTo
    {
        return $this->belongsTo(ReservationGuide::class);
    }

    public function hotelBooking(): BelongsTo
    {
        return $this->belongsTo(HotelBooking::class);
    }

    public function reservationBoat(): BelongsTo
    {
        return $this->belongsTo(ReservationBoat::class);
    }

    public function reservationPorter(): BelongsTo
    {
        return $this->belongsTo(ReservationPorter::class);
    }
}
