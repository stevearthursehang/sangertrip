<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

try {
    $user = User::where('email', 'stevearthursehang@gmail.com')->first();

    if (!$user) {
        echo "User not found!\n";
        exit(1);
    }

    $user->assignRole('super_admin');
    echo "Super admin role assigned successfully to {$user->email}\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
