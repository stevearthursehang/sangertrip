<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Boat extends Model
{
    use LogsActivity;

    protected $fillable = [
        'owner_name',
        'boat_name',
        'capacity',
        'price_per_day',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'price_per_day' => 'decimal:2',
            'is_verified' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['owner_name', 'boat_name', 'price_per_day', 'is_verified'])
            ->logOnlyDirty();
    }

    public function reservationBoats(): HasMany
    {
        return $this->hasMany(ReservationBoat::class);
    }
}
