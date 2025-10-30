<?php

return [


    'default' => env('FILESYSTEM_DISK', 'local'),


    'disks' => [
        'uploads' => [
            'driver' => 'local',
            'root' => '/home/easypanel/volumes/sis-pisconet360-uploads',
            'url' => env('APP_URL') . '/storage',
        ],
    ],
    'links' => [
        public_path('storage') => '/home/easypanel/volumes/sis-pisconet360-uploads',
    ],
];
