<?php

return [

    'disks' => [

        'uploads' => [
            'driver' => 'local',
            'root' => '/home/easypanel/volumes/sis-pisconet360-uploads',
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],


    ],
    'links' => [
        public_path('storage') => '/home/easypanel/volumes/sis-pisconet360-uploads',
    ],


];
