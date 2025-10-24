<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

try {
    // Check if UMKM admin already exists
    $existingUser = User::where('email', 'umkm@pasangtrip.com')->first();

    if ($existingUser) {
        echo "UMKM Admin user already exists!\n";
        echo "Email: " . $existingUser->email . "\n";
        echo "Name: " . $existingUser->name . "\n";
        echo "Role: " . $existingUser->role . "\n";

        // Check if Admin record exists
        $admin = Admin::where('user_id', $existingUser->id)->first();
        if (!$admin) {
            echo "Creating Admin record...\n";
            Admin::create([
                'user_id' => $existingUser->id,
                'department' => 'UMKM Management',
                'phone' => '08123456780',
            ]);
            echo "Admin record created successfully!\n";
        } else {
            echo "Admin record already exists.\n";
        }

        echo "\nYou can login to admin panel at: http://localhost:8000/admin\n";
        echo "Email: umkm@pasangtrip.com\n";
        echo "Password: umkm123\n";
        exit(0);
    }

    // Create new UMKM admin user
    echo "Creating new UMKM admin user...\n";

    $user = User::create([
        'name' => 'UMKM Admin',
        'email' => 'umkm@pasangtrip.com',
        'password' => Hash::make('umkm123'),
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    Admin::create([
        'user_id' => $user->id,
        'department' => 'UMKM Management',
        'phone' => '08123456780',
    ]);

    echo "UMKM Admin created successfully!\n";
    echo "Email: umkm@pasangtrip.com\n";
    echo "Password: umkm123\n";
    echo "\nYou can login to admin panel at: http://localhost:8000/admin\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
