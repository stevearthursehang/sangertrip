<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$user = User::where('email', 'umkm@pasangtrip.com')->first();

if ($user) {
    echo "UMKM Admin User ID: " . $user->id . "\n";
} else {
    echo "UMKM Admin not found\n";
}
