<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

try {
    // Find the user by email
    $user = User::where('email', 'stevearthursehang@gmail.com')->first();

    if (!$user) {
        echo "User with email stevearthursehang@gmail.com not found!\n";
        exit(1);
    }

    echo "Current user details:\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Current Role: " . $user->role . "\n";

    // Update role to super_admin
    $user->role = 'super_admin';
    $user->save();

    echo "\nRole updated successfully!\n";
    echo "New Role: " . $user->role . "\n";

    echo "\nYou can now login to admin panel at: http://localhost:8000/admin\n";
    echo "Email: stevearthursehang@gmail.com\n";
    echo "Password: 123456789\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
