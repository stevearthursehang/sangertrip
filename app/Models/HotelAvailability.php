<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelAvailability extends Model
{
    protected $fillable = [
        'room_type_id',
        'date',
        'available_rooms',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(HotelRoomType::class, 'room_type_id');
    }
}
