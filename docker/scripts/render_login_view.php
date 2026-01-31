<?php
$containerAutoload = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($containerAutoload)) {
	echo "vendor/autoload.php not found\n";
	exit(1);
}
require $containerAutoload;
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo view('auth.login')->render();
// Force cookies/session might not be available; render view with empty errors bag
use Illuminate\Support\ViewErrorBag;
use Illuminate\Support\Facades\View as ViewFacade;

$errors = new ViewErrorBag();
ViewFacade::share('errors', $errors);
echo view('auth.login')->render();
