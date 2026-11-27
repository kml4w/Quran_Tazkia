<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Auth;

// 1. Reset role kamilawardah676@gmail.com ke user
$kamila = User::where('email', 'kamilawardah676@gmail.com')->first();
if ($kamila) {
    $kamila->role = 'user';
    $kamila->save();
}

// 2. Buat atau update HANYA SATU akun admin: admin@tazkia.ac.id
$adminUser = User::where('email', 'admin@tazkia.ac.id')->first();
if (! $adminUser) {
    $adminUser = new User;
    $adminUser->name = 'Administrator Tazkia';
    $adminUser->email = 'admin@tazkia.ac.id';
}

$adminUser->password = 'admin123'; // Cast 'hashed' akan meng-hash ini 1x
$adminUser->role = 'admin';
$adminUser->is_active = true;
$adminUser->xp = 1000;
$adminUser->streak = 0;
$adminUser->save();

echo "Akun admin@tazkia.ac.id berhasil disimpan dengan role = admin.\n";

// 3. Test Autentikasi secara langsung
$attemptSuccess = Auth::attempt([
    'email' => 'admin@tazkia.ac.id',
    'password' => 'admin123',
]);

echo "Hasil Auth::attempt('admin@tazkia.ac.id', 'admin123'): ".($attemptSuccess ? 'BERHASIL (TRUE)' : 'GAGAL (FALSE)')."\n";
