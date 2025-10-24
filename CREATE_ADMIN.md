# Cara Membuat User Admin

## Opsi 1: Via Artisan Tinker (Recommended)

1. Buka terminal di folder project
2. Jalankan command:
```bash
php artisan tinker
```

3. Copy-paste code berikut:
```php
$user = \App\Models\User::create([
    'name' => 'Super Admin',
    'email' => 'admin@pasangtrip.com',
    'password' => bcrypt('password'),
    'role' => 'super_admin',
    'email_verified_at' => now(),
]);

\App\Models\SuperAdmin::create([
    'user_id' => $user->id,
    'full_name' => 'Super Administrator',
    'phone' => '08123456789',
]);

echo "Admin created successfully!\n";
echo "Email: admin@pasangtrip.com\n";
echo "Password: password\n";
```

4. Tekan Enter
5. Ketik `exit` untuk keluar dari tinker

## Opsi 2: Via Seeder

1. Jalankan command:
```bash
php artisan db:seed --class=AdminUserSeeder
```

## Opsi 3: Via Filament Command

1. Jalankan command:
```bash
php artisan make:filament-user
```

2. Ikuti prompt:
   - Name: Super Admin
   - Email: admin@pasangtrip.com
   - Password: password
   - Password confirmation: password

3. Kemudian buat SuperAdmin record via tinker:
```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'admin@pasangtrip.com')->first();
$user->role = 'super_admin';
$user->save();

\App\Models\SuperAdmin::create([
    'user_id' => $user->id,
    'full_name' => 'Super Administrator',
    'phone' => '08123456789',
]);
```

## Login ke Admin Panel

1. Jalankan server:
```bash
php artisan serve
```

2. Buka browser dan akses:
```
http://localhost:8000/admin
```

3. Login dengan:
   - **Email**: admin@pasangtrip.com
   - **Password**: password

## Membuat Admin Lainnya

### Tourism Admin
```php
$user = \App\Models\User::create([
    'name' => 'Tourism Admin',
    'email' => 'tourism@pasangtrip.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);

\App\Models\Admin::create([
    'user_id' => $user->id,
    'department' => 'Dinas Pariwisata',
    'phone' => '08123456790',
]);
```

### Hotel Admin
```php
$user = \App\Models\User::create([
    'name' => 'Hotel Admin',
    'email' => 'hotel@pasangtrip.com',
    'password' => bcrypt('password'),
    'role' => 'hotel_admin',
    'email_verified_at' => now(),
]);

\App\Models\HotelAdmin::create([
    'user_id' => $user->id,
    'hotel_id' => 1, // ID hotel yang sudah ada
    'phone' => '08123456791',
]);
```

## Troubleshooting

### Error: "Class 'App\Models\User' not found"
Pastikan Anda sudah menjalankan:
```bash
composer dump-autoload
```

### Error: "SQLSTATE[23000]: Integrity constraint violation"
Email sudah terdaftar. Gunakan email lain atau hapus user lama:
```php
\App\Models\User::where('email', 'admin@pasangtrip.com')->delete();
```

### Lupa Password
Reset via tinker:
```php
$user = \App\Models\User::where('email', 'admin@pasangtrip.com')->first();
$user->password = bcrypt('newpassword');
$user->save();
```