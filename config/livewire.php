<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Asset URL
    |--------------------------------------------------------------------------
    |
    | This value is the base URL for your Livewire assets, which includes your
    | JavaScript and CSS files. This should match the URL you serve these
    | files from so Livewire knows where to load its resources from.
    |
    */

    'asset_url' => env('APP_URL') . '/vendor/livewire',

    /*
    |--------------------------------------------------------------------------
    | Middleware Group
    |--------------------------------------------------------------------------
    |
    | This value is the middleware group that Livewire uses. You can change it
    | if you need to, but for the vast majority of cases, you shouldn't.
    |
    */

    'middleware_group' => 'web',

    /*
    |--------------------------------------------------------------------------
    | Manifest File Path
    |--------------------------------------------------------------------------
    |
    | This value is the path to the manifest file that is used to determine
    | the current version of the assets. You may change this path if you
    | have moved your manifest file to a custom location.
    |
    */

    'manifest_path' => public_path('vendor/livewire/manifest.json'),

    /*
    |--------------------------------------------------------------------------
    | Temporary File Uploads
    |--------------------------------------------------------------------------
    |
    | This value is the configuration for Livewire's temporary file uploads.
    | You can set the disk where these uploads should be stored temporarily.
    |
    */

    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_DISK', 'default'),
        'rules' => [
            'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:12288', // 12MB
        ],
    ],
];
