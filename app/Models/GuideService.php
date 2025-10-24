<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuideService extends Model
{
    protected $fillable = [
        'guide_id',
        'service_name',
        'description',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }

    public function reservationGuideServices(): HasMany
    {
        return $this->hasMany(ReservationGuideService::class, 'service_id');
    }
}
