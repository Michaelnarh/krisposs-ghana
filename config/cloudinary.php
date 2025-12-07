<?php

return [

    /*
    |------------------------------------------------------------------
    | Primary Cloudinary URL (recommended)
    |------------------------------------------------------------------
    */
    'cloud_url' => env('CLOUDINARY_URL'),

    /*
    |------------------------------------------------------------------
    | Explicit cloud credentials (fallback)
    |------------------------------------------------------------------
    */
    'cloud' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key'    => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
    ],

    /*
    |------------------------------------------------------------------
    | Also provide top-level keys in case the package reads them directly
    |------------------------------------------------------------------
    */
    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key'    => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),

    'upload_preset'    => env('CLOUDINARY_UPLOAD_PRESET'),
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL'),
    'notification_url' => env('CLOUDINARY_NOTIFICATION_URL'),
    'upload_route'     => env('CLOUDINARY_UPLOAD_ROUTE'),
    'upload_action'    => env('CLOUDINARY_UPLOAD_ACTION'),

];
