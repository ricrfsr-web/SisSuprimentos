<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$users = User::all();
$admins = User::where('role','admin')->get();

echo 'Total users: ' . $users->count() . PHP_EOL;
echo 'Admin users: ' . $admins->count() . PHP_EOL;
if ($admins->count()) {
    echo PHP_EOL;
    foreach ($admins as $a) {
        echo "- {$a->id} | {$a->name} | {$a->email} | role: {$a->role}\n";
    }
}
