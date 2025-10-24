<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$user = User::where('email', 'admin@pasangtrip.com')->first();

if ($user) {
    echo "Admin exists: " . $user->name . " (" . $user->email . ")\n";
    echo "Role: " . $user->role . "\n";
} else {
    echo "Admin does not exist\n";
}
