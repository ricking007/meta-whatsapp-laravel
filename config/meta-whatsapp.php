<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Meta Graph API
    |--------------------------------------------------------------------------
    */
    'base_url' => env('META_WA_BASE_URL', 'https://graph.facebook.com'),
    'graph_version' => env('META_WA_GRAPH_VERSION', 'v23.0'),

    /*
    |--------------------------------------------------------------------------
    | Credentials
    |--------------------------------------------------------------------------
    */
    'phone_number_id' => env('META_WA_PHONE_NUMBER_ID'),
    'access_token' => env('META_WA_ACCESS_TOKEN'),
    'verify_token' => env('META_WA_VERIFY_TOKEN'),
    'app_secret' => env('META_WA_APP_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    */
    'country_code' => env('META_WA_DEFAULT_COUNTRY_CODE', '55'),
    'timeout' => (int) env('META_WA_TIMEOUT', 15),
];
