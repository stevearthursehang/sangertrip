<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, LogsActivity, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'health_certificate_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Filament access control
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'area_admin', 'promotion_admin', 'umkm_admin', 'hotel_admin', 'guide']);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role'])
            ->logOnlyDirty();
    }

    // Relationships
    public function superAdmin()
    {
        return $this->hasOne(SuperAdmin::class);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function hotelAdmin()
    {
        return $this->hasOne(HotelAdmin::class);
    }

    public function guestProfile()
    {
        return $this->hasOne(GuestProfile::class);
    }

    public function guides()
    {
        return $this->hasMany(Guide::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'guest_id');
    }

    public function mediaGallery()
    {
        return $this->hasMany(MediaGallery::class, 'admin_id');
    }

    // Helper methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAreaAdmin(): bool
    {
        return $this->role === 'area_admin';
    }

    public function isPromotionAdmin(): bool
    {
        return $this->role === 'promotion_admin';
    }

    public function isUmkmAdmin(): bool
    {
        return $this->role === 'umkm_admin';
    }

    public function isHotelAdmin(): bool
    {
        return $this->role === 'hotel_admin';
    }

    public function isGuide(): bool
    {
        return $this->role === 'guide';
    }

    public function isGuest(): bool
    {
        return $this->role === 'guest';
    }
}