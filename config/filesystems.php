<?php

return [

    'disks' => [

        'uploads' => [
            'driver' => 'local',
            'root' => storage_path('app/public'), // <-- CORREGIDO
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],


    ],
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],


];
