<?php

use App\Models\Libro;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Libro::all()->each(function($l) {
    if (!$l->slug) {
        $l->slug = Str::slug($l->tituloLibro) . '-' . Str::random(5);
        $l->save();
        echo "Slug created for: " . $l->tituloLibro . "\n";
    }
});
