<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$userId = $argv[1] ?? null;

if ($userId) {
    $user = User::find($userId);
} else {
    $user = User::where('email', 'stevearthursehang@gmail.com')->first();
}

if ($user) {
    echo "User: " . $user->name . " (" . $user->email . ")\n";
    echo "Role: " . $user->role . "\n";
    echo "Has Roles: " . ($user->roles->count() > 0 ? 'Yes' : 'No') . "\n";

    if ($user->roles->count() > 0) {
        echo "Roles:\n";
        foreach ($user->roles as $role) {
            echo "  - " . $role->name . "\n";
        }
    }

    echo "Permissions:\n";
    $permissions = $user->getAllPermissions();
    if ($permissions->count() > 0) {
        foreach ($permissions as $permission) {
            echo "  - " . $permission->name . "\n";
        }
    } else {
        echo "  No permissions assigned\n";
    }

    echo "Can access panel: " . (in_array($user->role, ['super_admin', 'admin', 'hotel_admin', 'guide']) ? 'Yes' : 'No') . "\n";
} else {
    echo "User not found\n";
}
