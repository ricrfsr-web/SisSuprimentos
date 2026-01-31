<?php
require '/var/www/sissuprimentos/vendor/autoload.php';
$app = require '/var/www/sissuprimentos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$u = App\Models\User::where('email','dev@example.com')->first();
if (! $u) { echo 'no-user\n'; exit(0); }
$out = [
    'id' => $u->id,
    'email' => $u->email,
    'role' => $u->role,
    'hash' => $u->password,
    'hash_check_secret' => Illuminate\Support\Facades\Hash::check('secret', $u->password) ? 'true' : 'false'
];
echo json_encode($out, JSON_PRETTY_PRINT) . "\n";
