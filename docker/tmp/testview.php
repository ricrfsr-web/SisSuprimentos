<?php
require '/var/www/sissuprimentos/vendor/autoload.php';
$app = require '/var/www/sissuprimentos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
try {
    echo view('components.layouts.app')->render();
} catch (Throwable $e) {
    echo get_class($e) . "\n" . $e->getMessage();
}
