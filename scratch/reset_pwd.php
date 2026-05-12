<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'admin@silfi.com')->first();
if ($user) {
    $user->password = Hash::make('password');
    $user->save();
    echo "Password for admin@silfi.com has been reset to 'password'\n";
} else {
    echo "User admin@silfi.com not found\n";
}
