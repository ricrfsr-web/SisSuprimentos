<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$items = \App\Models\DodItem::select('codigo_contabil')->distinct()->get();

echo "Unique codigo_contabil values in DB:\n";
foreach ($items as $item) {
    echo "'{$item->codigo_contabil}'\n";
}
