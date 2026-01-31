<?php
require '/var/www/sissuprimentos/vendor/autoload.php';
$app = require '/var/www/sissuprimentos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$users = App\Models\User::limit(20)->get(['id','email','name','role']);
foreach($users as $u) { echo "{$u->id} | {$u->email} | {$u->name} | {$u->role}\n"; }
