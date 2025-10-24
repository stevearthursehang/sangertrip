# PasangTrip - Tour & Guide Management System

Website sistem manajemen tour dan guide untuk destinasi wisata dengan Laravel 12 dan Filament 4.

## 🎯 Fitur Utama

### Untuk Tamu/Guest
- 📅 Booking reservasi online (lokasi, tanggal, jumlah tamu)
- 📝 Input data pribadi dan upload sertifikat kesehatan (PDF)
- 🚤 Pemilihan perahu (opsional)
- 🏨 Pemilihan hotel dan tipe kamar
- 👨‍🏫 Pemilihan guide berlisensi (max 4 tamu per guide)
- 🎒 Pemilihan porter (untuk grup > 4 orang)
- 💳 Pembayaran via Midtrans
- 📧 Email konfirmasi booking

### Untuk Admin
- 👥 **Super Admin**: Full access ke semua fitur
- 🏛️ **Tourism Admin**: Kelola reservasi, kirim notifikasi ke instansi
- 🏨 **Hotel Admin**: Kelola kamar, availability, dan rates
- ⛰️ **Post Admin**: Quick booking untuk walk-in guests
- 📊 Dashboard dengan statistik dan activity log
- 📄 Generate PDF untuk laporan
- 🖼️ Kelola media gallery (blog/promosi)
- 🏪 Kelola promosi UMKM

## 🛠️ Tech Stack

- **Backend**: Laravel 12.34.0
- **Admin Panel**: Filament 4.1.9
- **Database**: MySQL
- **Payment**: Midtrans PHP SDK
- **PDF**: Laravel DomPDF
- **Activity Log**: Spatie Laravel Activity Log
- **Frontend**: Livewire 3.6.4

## 📦 Quick Start

### 1. Create Admin User
```bash
php artisan tinker
```

Jalankan:
```php
$user = \App\Models\User::create(['name' => 'Super Admin', 'email' => 'admin@pasangtrip.com', 'password' => bcrypt('password'), 'role' => 'super_admin', 'email_verified_at' => now()]);
\App\Models\SuperAdmin::create(['user_id' => $user->id, 'full_name' => 'Super Administrator', 'phone' => '08123456789']);
exit
```

### 2. Run Server
```bash
php artisan serve
```

### 3. Access Admin Panel
```
http://localhost:8000/admin
```

**Login:**
- Email: `admin@pasangtrip.com`
- Password: `password`

## 📚 Dokumentasi Lengkap

- [SETUP_GUIDE.md](SETUP_GUIDE.md) - Panduan setup lengkap
- [PROGRESS_UPDATE.md](PROGRESS_UPDATE.md) - Status progress
- [CREATE_ADMIN.md](CREATE_ADMIN.md) - Cara membuat admin

## ⚠️ PENTING: Aktifkan PHP Extension `intl`

1. Edit `C:\xampp\php\php.ini`
2. Uncomment: `extension=intl`
3. Restart Apache

## 📁 Database Schema

### 30+ Tables dengan Features:
- ✅ Auto-calculate reservation total
- ✅ Triggers untuk update otomatis
- ✅ Activity logging
- ✅ Payment allocation tracking

### Core Tables:
- `users` (5 roles), `locations`, `guides`, `hotels`, `reservations`, `payments`

## 🔐 Roles

| Role | Access |
|------|--------|
| super_admin | Full access |
| admin | Tourism operations |
| hotel_admin | Hotel management |
| guide | View bookings |
| guest | Make reservations |

## 📋 Development Status

**Current**: 🟢 60% Complete

✅ **Completed:**
- Database & migrations
- 25 Models dengan relationships
- Filament setup
- Activity logging
- Midtrans config

🔄 **In Progress:**
- Filament resources
- Business logic

📝 **TODO:**
- Booking wizard
- Payment integration
- Email notifications
- Frontend pages

## 🚀 Commands

```bash
# Clear cache
php artisan optimize:clear

# Run migrations
php artisan migrate

# Run tests
php artisan test
```

## 📞 Support

Email: support@pasangtrip.com

---

**Version**: 1.0.0 | **Status**: In Development