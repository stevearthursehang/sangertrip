# PasangTrip - Tour & Guide Website Setup Guide

## ✅ Yang Sudah Disetup

### 1. **Dependencies Terinstall**
- ✅ Laravel 12.34.0
- ✅ Filament 4.1.9 (Admin Panel)
- ✅ Spatie Laravel Activity Log 4.10.2 (untuk tracking history)
- ✅ Midtrans PHP 2.6.2 (Payment Gateway)
- ✅ Laravel DomPDF 3.1.1 (untuk generate PDF)
- ✅ Livewire 3.6.4

### 2. **Database Setup**
- ✅ Database MySQL `pasangtrip` sudah dibuat
- ✅ Semua migrations sudah berhasil dijalankan
- ✅ 30+ tabel sudah dibuat dengan relasi lengkap
- ✅ Stored procedures dan triggers untuk auto-calculate reservation total
- ✅ Check constraints untuk validasi data
- ✅ Activity log tables untuk tracking perubahan

### 3. **Models**
Semua models sudah dibuat:
- ✅ User (dengan role: super_admin, admin, guide, guest, hotel_admin)
- ✅ SuperAdmin, Admin, HotelAdmin, GuestProfile
- ✅ Location, Guide, GuideService
- ✅ Hotel, HotelRoomType, HotelRate, HotelAvailability
- ✅ Reservation, ReservationGuide, ReservationGuideService
- ✅ HotelBooking, Porter, ReservationPorter
- ✅ Boat, ReservationBoat
- ✅ Payment, PaymentAllocation
- ✅ Institution, EmergencyNotification
- ✅ MediaGallery

### 4. **Filament Admin Panel**
- ✅ Filament 4 terinstall dan dikonfigurasi
- ✅ Admin panel provider sudah dibuat
- ✅ Assets sudah dipublish

## 📋 Langkah Selanjutnya

### PENTING: Aktifkan PHP Extension `intl`
Sebelum melanjutkan, Anda harus mengaktifkan extension PHP `intl`:

1. Buka file `C:\xampp\php\php.ini`
2. Cari baris `;extension=intl`
3. Hapus tanda titik koma (;) sehingga menjadi `extension=intl`
4. Simpan file
5. Restart Apache di XAMPP Control Panel

### 1. **Update User Model**
File: `app/Models/User.php`

Tambahkan relationships dan konfigurasi:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
        return in_array($this->role, ['super_admin', 'admin', 'hotel_admin']);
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

    // Helper methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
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
```

### 2. **Buat Filament Resources**

Jalankan command berikut untuk membuat Filament resources:

```bash
# Core Resources
php artisan make:filament-resource User --generate
php artisan make:filament-resource Location --generate
php artisan make:filament-resource Guide --generate
php artisan make:filament-resource Hotel --generate
php artisan make:filament-resource Reservation --generate
php artisan make:filament-resource Porter --generate
php artisan make:filament-resource Boat --generate
php artisan make:filament-resource Payment --generate
php artisan make:filament-resource Institution --generate
php artisan make:filament-resource MediaGallery --generate
```

### 3. **Setup Midtrans Configuration**

File: `config/midtrans.php` (buat file baru)

```php
<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
```

### 4. **Buat Seeder untuk Data Awal**

```bash
php artisan make:seeder DatabaseSeeder
```

Isi dengan data sample untuk testing.

### 5. **Buat User Admin Pertama**

```bash
php artisan make:filament-user
```

Atau buat manual via tinker:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name' => 'Super Admin',
    'email' => 'admin@pasangtrip.com',
    'password' => bcrypt('password'),
    'role' => 'super_admin',
]);

\App\Models\SuperAdmin::create([
    'user_id' => $user->id,
    'full_name' => 'Super Admin',
    'phone' => '08123456789',
]);
```

### 6. **Jalankan Development Server**

```bash
php artisan serve
```

Akses admin panel di: `http://localhost:8000/admin`

### 7. **Fitur yang Perlu Diimplementasikan**

#### A. **Booking Flow (Frontend)**
- Halaman pemilihan lokasi dan tanggal
- Form data pribadi guest + upload health certificate (PDF)
- Pemilihan perahu (optional)
- Pemilihan hotel (optional)
- Pemilihan guide (berdasarkan lisensi)
- Pemilihan porter (jika guest > 4)
- Payment dengan Midtrans
- Konfirmasi booking

#### B. **Admin Features**
1. **Super Admin**
   - Manage semua users dan roles
   - View activity logs
   - Manage institutions
   - Approve guides, hotels, boats

2. **Tourism Admin**
   - Manage reservations
   - Send email notifications ke institutions
   - Generate PDF reports
   - Manage locations
   - Manage media gallery (blog/promosi)

3. **Post Admin (Area Pendakian)**
   - Quick booking untuk walk-in guests
   - View reservations untuk area tertentu

4. **Hotel Admin**
   - Manage room types
   - Manage availability
   - Manage rates
   - View bookings

#### C. **Email Notifications**
- Setup mail configuration
- Buat email templates untuk:
  - Booking confirmation
  - Payment confirmation
  - Institution notifications (PDF attachment)

#### D. **PDF Generation**
- Booking summary
- Guest details
- Guide/Porter/Boat assignments
- Hotel bookings

#### E. **UMKM Promotion Pages**
- CRUD untuk UMKM listings
- Public pages untuk display

#### F. **Blog/Media Gallery**
- CRUD untuk posts
- Public pages untuk display
- Social media integration

### 8. **Testing**

```bash
php artisan test
```

## 📁 Struktur Database

### Tabel Utama:
- `users` - User accounts dengan roles
- `locations` - Destinasi wisata
- `guides` - Data guide dengan lisensi
- `hotels` - Data hotel
- `reservations` - Booking utama
- `payments` - Transaksi pembayaran
- `activity_log` - History perubahan data

### Relasi Penting:
- 1 Reservation bisa punya multiple guides, porters, boats
- 1 Guide max 4 guests
- Payment allocation tracking untuk distribusi pembayaran
- Auto-calculate total via stored procedure

## 🔐 Roles & Permissions

1. **super_admin** - Full access
2. **admin** - Tourism department admin
3. **hotel_admin** - Hotel management
4. **guide** - View own bookings
5. **guest** - Make reservations

## 📧 Email Configuration

Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pasangtrip.com
MAIL_FROM_NAME="PasangTrip"
```

## 🚀 Deployment Checklist

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate app key: `php artisan key:generate`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Optimize: `php artisan optimize`
- [ ] Setup queue worker
- [ ] Setup scheduled tasks (cron)
- [ ] Configure Midtrans production keys
- [ ] Setup SSL certificate
- [ ] Configure backup strategy

## 📞 Support

Untuk pertanyaan atau bantuan, silakan hubungi tim development.

---

**Status**: ✅ Database & Models Setup Complete
**Next**: Implement Filament Resources & Business Logic