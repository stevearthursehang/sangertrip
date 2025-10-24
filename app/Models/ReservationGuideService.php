<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationGuideService extends Model
{
    protected $fillable = [
        'reservation_guide_id',
        'service_id',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function reservationGuide(): BelongsTo
    {
        return $this->belongsTo(ReservationGuide::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(GuideService::class, 'service_id');
    }
}
