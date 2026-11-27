<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$user = User::first();
if ($user) {
    $user->role = 'admin';
    $user->is_active = true;
    $user->save();
    echo "SUCCESS: User {$user->name} ({$user->email}) is now an admin.\n";
} else {
    echo "NO USER FOUND\n";
}
