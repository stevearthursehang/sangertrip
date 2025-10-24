<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Location extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'type',
        'description',
        'address',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'description', 'address'])
            ->logOnlyDirty();
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
