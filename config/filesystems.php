<?php

return [

    'disks' => [

        'uploads' => [
            'driver' => 'local',
            'root' => storage_path('app/public'), // <-- CORREGIDO
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],

        'backups' => [
            'driver' => 'local',
            'root' => storage_path('app/backups'),
            'visibility' => 'private',
        ],


    ],
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],


];
