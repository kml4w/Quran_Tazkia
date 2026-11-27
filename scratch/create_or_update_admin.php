<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

// 1. Akun Admin Dedicated
$adminUser = User::where('email', 'admin@tazkia.ac.id')->first();
if (! $adminUser) {
    $adminUser = User::create([
        'name' => 'Administrator Tazkia',
        'email' => 'admin@tazkia.ac.id',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true,
        'xp' => 1000,
        'level' => 5,
    ]);
    echo "Akun dedicated admin@tazkia.ac.id BERHASIL dibuat!\n";
} else {
    $adminUser->update([
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true,
    ]);
    echo "Akun dedicated admin@tazkia.ac.id BERHASIL diperbarui!\n";
}

// 2. Akun Kamila Wardah (jika login pakai akun pertama)
$kamila = User::where('email', 'kamilawardah676@gmail.com')->first();
if ($kamila) {
    $kamila->update([
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true,
    ]);
    echo "Akun kamilawardah676@gmail.com BERHASIL diperbarui passwordnya ke admin123!\n";
}
