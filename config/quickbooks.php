<?php
return [

    /*
    |--------------------------------------------------------------------------
    | QuickBooks Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials and settings needed to connect
    | to the QuickBooks Online API. You can set your client ID, client secret,
    | redirect URI, and environment (sandbox or production) here.
    |
    */

    'client_id' => env('QB_CLIENT_ID', 'your-client-id'),

    'client_secret' => env('QB_CLIENT_SECRET', 'your-client-secret'),

    'redirect_uri' => env('QB_REDIRECT_URI', 'http://your-callback-url'),

    'environment' => env('QB_ENV', 'development') // Options: 'development' or 'production'

];