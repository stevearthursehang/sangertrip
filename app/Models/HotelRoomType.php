<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HotelRoomType extends Model
{
    protected $fillable = [
        'hotel_id',
        'name',
        'base_price',
        'capacity',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function rates(): HasMany
    {
        return $this->hasMany(HotelRate::class, 'room_type_id');
    }

    public function availability(): HasMany
    {
        return $this->hasMany(HotelAvailability::class, 'room_type_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(HotelBooking::class, 'room_type_id');
    }
}
