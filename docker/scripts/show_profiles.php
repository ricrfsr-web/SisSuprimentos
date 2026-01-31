<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Profile;

foreach(Profile::all() as $p){
    echo $p->id . ' - ' . $p->slug . PHP_EOL;
}

$rows = \DB::table('profile_user')->get();
if ($rows->isEmpty()){
    echo 'No profile_user rows' . PHP_EOL;
} else {
    foreach($rows as $r){
        echo json_encode((array)$r) . PHP_EOL;
    }
}
