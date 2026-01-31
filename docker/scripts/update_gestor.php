<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$u = User::where('role','gestor')->first();
if(!$u){ echo 'gestor not found\n'; exit(1); }
$u->password = bcrypt('password');
$u->save();
echo 'updated '. $u->email ."\n";
