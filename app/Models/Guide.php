<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Guide extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'bio',
        'license_type',
        'license_file',
        'price_per_group',
        'max_guests',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'price_per_group' => 'decimal:2',
            'is_verified' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['license_type', 'price_per_group', 'is_verified'])
            ->logOnlyDirty();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(GuideService::class);
    }

    public function reservationGuides(): HasMany
    {
        return $this->hasMany(ReservationGuide::class);
    }
}
