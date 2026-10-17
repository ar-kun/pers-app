<?php

return [
    // Professional account API. Choose a supported version from the Meta app dashboard.
    // No Basic Display fallback, no production mock feed, and no arbitrary API host.
    'auth_mode' => env('INSTAGRAM_AUTH_MODE', 'instagram'),
    'access_token' => env('INSTAGRAM_ACCESS_TOKEN', ''),
    'user_id' => env('INSTAGRAM_USER_ID', ''),
    'api_version' => env('INSTAGRAM_API_VERSION', ''),
    'username' => env('INSTAGRAM_USERNAME', 'upm.ummi'),
    'cache_duration' => (int) env('INSTAGRAM_CACHE_DURATION', 900),
    'stale_duration' => (int) env('INSTAGRAM_STALE_DURATION', 21600),
    'failure_cooldown' => (int) env('INSTAGRAM_FAILURE_COOLDOWN', 60),
];
