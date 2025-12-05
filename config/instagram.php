<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Instagram API Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your Instagram API credentials and settings.
    | You'll need to create a Facebook App and get Instagram Basic Display API access.
    |
    */

    'access_token' => env('INSTAGRAM_ACCESS_TOKEN', ''),
    'user_id' => env('INSTAGRAM_USER_ID', ''),
    'username' => env('INSTAGRAM_USERNAME', 'upm.ummi'),
    'profile_url' => env('INSTAGRAM_PROFILE_URL', 'https://www.instagram.com/'),

    /*
    |--------------------------------------------------------------------------
    | Instagram API Endpoints
    |--------------------------------------------------------------------------
    */

    'api_base_url' => 'https://graph.instagram.com',

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */

    'cache_enabled' => env('INSTAGRAM_CACHE_ENABLED', true),
    'cache_duration' => env('INSTAGRAM_CACHE_DURATION', 3600), // 1 hour in seconds
];
