<?php

use App\Models\DocumentoFormal;
use Illuminate\Support\Str;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

DocumentoFormal::all()->each(function($d) {
    if (!$d->slug) {
        $d->slug = Str::slug($d->tituloDF) . '-' . Str::random(5);
        $d->save();
        echo "Slug created for: " . $d->tituloDF . "\n";
    }
});
