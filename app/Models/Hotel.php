<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Hotel extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'address',
        'partner_external',
        'contact_phone',
        'email',
        'admin_user_id',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'partner_external' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'contact_phone', 'email', 'is_verified'])
            ->logOnlyDirty();
    }

    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function hotelAdmins(): HasMany
    {
        return $this->hasMany(HotelAdmin::class);
    }

    public function roomTypes(): HasMany
    {
        return $this->hasMany(HotelRoomType::class);
    }
}
