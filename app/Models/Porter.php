<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Porter extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'daily_rate',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'daily_rate'])
            ->logOnlyDirty();
    }

    public function reservationPorters(): HasMany
    {
        return $this->hasMany(ReservationPorter::class);
    }
}
