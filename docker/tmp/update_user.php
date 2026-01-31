<?php
$projectRoot = '/var/www/sissuprimentos';
require $projectRoot . '/vendor/autoload.php';
$app = require $projectRoot . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
App\Models\User::where('email','dev@example.com')->update(['password'=>Illuminate\Support\Facades\Hash::make('secret')]);
echo 'updated\n';
