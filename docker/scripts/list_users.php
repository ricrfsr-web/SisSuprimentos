<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = User::all();
$out = [];
foreach ($users as $u) {
    $out[] = [
        'id' => $u->id,
        'name' => $u->name,
        'email' => $u->email,
        'role' => $u->role,
        'lotacao' => $u->lotacao,
        'password_is_teste123' => Hash::check('teste123', $u->password),
        'password_display' => Hash::check('teste123', $u->password) ? 'teste123' : 'desconhecida',
    ];
}

echo json_encode($out, JSON_PRETTY_PRINT) . PHP_EOL;