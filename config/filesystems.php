<?php

return [

    'disks' => [

        // 'uploads' => [
        //     'driver' => 'local',
        //     'root' => '/home/easypanel/volumes/sis-pisconet360-uploads',
        //     'url' => env('APP_URL') . '/storage',
        //     'visibility' => 'public',
        // ],
        'uploads' => [
            'driver' => 'local',
            'root' => storage_path('app/public'), // <-- CORREGIDO
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],


    ],
    // 'links' => [
    //     public_path('storage') => '/home/easypanel/volumes/sis-pisconet360-uploads',
    // ],
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],


];
