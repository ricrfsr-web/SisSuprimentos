<?php
require '/var/www/sissuprimentos/vendor/autoload.php';
$app = require '/var/www/sissuprimentos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$out = [
  'driver' => config('session.driver'),
  'cookie' => config('session.cookie'),
  'lifetime' => config('session.lifetime'),
  'path' => config('session.files'),
  'encrypt' => config('session.encrypt'),
  'domain' => config('session.domain')
];
echo json_encode($out, JSON_PRETTY_PRINT) . "\n";
