<?php

return [


    'default' => env('FILESYSTEM_DISK', 'local'),


    'disks' => [

        // 'uploads' => [
        //     'driver' => 'local',
        //     'root' => storage_path('app/public'),
        // 'root' => env('UPLOADS_PATH', storage_path('app/public')),
        //     'url' => env('APP_URL') . '/storage',
        //     'visibility' => 'public',
        //     'throw' => false,
        // ],
        'uploads' => [
            'driver' => 'local',
            'root' => '/home/easypanel/volumes/sis-pisconet360-uploads',
            // 'url' => env('APP_URL') . '/storage',
            'url' => env('APP_URL') . '/uploads',
            'visibility' => 'public',
        ],

    ],


    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
