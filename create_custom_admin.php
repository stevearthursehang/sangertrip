<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Hash;

try {
    // Check if admin already exists
    $existingUser = User::where('email', 'stevearthursehang@gmail.com')->first();

    if ($existingUser) {
        echo "Admin user already exists!\n";
        echo "Email: " . $existingUser->email . "\n";
        echo "Name: " . $existingUser->name . "\n";
        echo "Role: " . $existingUser->role . "\n";

        // Check if SuperAdmin record exists
        $superAdmin = SuperAdmin::where('user_id', $existingUser->id)->first();
        if (!$superAdmin) {
            echo "Creating SuperAdmin record...\n";
            SuperAdmin::create([
                'user_id' => $existingUser->id,
                'full_name' => 'Steve Arthur Sehang',
                'phone' => '08123456789',
            ]);
            echo "SuperAdmin record created successfully!\n";
        } else {
            echo "SuperAdmin record already exists.\n";
        }

        echo "\nYou can login to admin panel at: http://localhost:8000/admin\n";
        echo "Email: stevearthursehang@gmail.com\n";
        echo "Password: 123456789\n";
        exit(0);
    }

    // Create new admin user
    echo "Creating new admin user...\n";

    $user = User::create([
        'name' => 'Steve Arthur Sehang',
        'email' => 'stevearthursehang@gmail.com',
        'password' => Hash::make('12345678'),
        'role' => 'super_admin',
        'email_verified_at' => now(),
    ]);

    SuperAdmin::create([
        'user_id' => $user->id,
        'full_name' => 'Steve Arthur Sehang',
        'phone' => '08123456789',
    ]);

    echo "Admin created successfully!\n";
    echo "Email: stevearthursehang@gmail.com\n";
    echo "Password: 12345678\n";
    echo "\nYou can login to admin panel at: http://localhost:8000/admin\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
