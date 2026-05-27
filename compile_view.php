<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$compiler = app('blade.compiler');
$content = file_get_contents(__DIR__.'/resources/views/livewire/institucion/show.blade.php');
$compiled = $compiler->compileString($content);
file_put_contents('compiled_show.php', $compiled);

// Parse the compiled PHP to find syntax errors
exec('php -l compiled_show.php', $output, $return);
echo implode("\n", $output);
