<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Filament Panel Providers
    |--------------------------------------------------------------------------
    |
    | Here you may specify one or more panel providers that Filament should
    | use. This is where you tell Filament to use your custom admin panel.

    */

    'providers' => [
        App\Filament\AdminPanel\AdminPanelProvider::class,
    ],



    /*
    |--------------------------------------------------------------------------
    | Broadcasting
    |--------------------------------------------------------------------------
    |
    | Uncomment and configure the following if you want to connect Filament
    | to a Pusher-compatible websockets server for real-time notifications.
    |
    */

    'broadcasting' => [
        // 'echo' => [
        //     'broadcaster' => 'pusher',
        //     'key' => env('VITE_PUSHER_APP_KEY'),
        //     'cluster' => env('VITE_PUSHER_APP_CLUSTER'),
        //     'forceTLS' => true,
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | This is the storage disk Filament will use to put media. You may use any
    | of the disks defined in the `config/filesystems.php`.
    |
    */

    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),

];
