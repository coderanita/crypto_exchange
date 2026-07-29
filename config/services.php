<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'recaptcha' => [
        'secret' => env('NOCAPTCHA_SECRET'),
        'sitekey' => env('NOCAPTCHA_SITEKEY'),
    ],

    'transak' => [
        'environment' => env('TRANSAK_ENV', 'staging'),
        'api_key' => env('TRANSAK_API_KEY'),
        'api_secret' => env('TRANSAK_API_SECRET'),
        'referrer_domain' => env('TRANSAK_REFERRER_DOMAIN', env('APP_URL')),
        'token_url' => env('TRANSAK_TOKEN_URL', (env('TRANSAK_ENV', 'staging') === 'production' 
            ? 'https://api.transak.com/partners/api/v2/refresh-token' 
            : 'https://api-stg.transak.com/partners/api/v2/refresh-token')),
        'widget_session_url' => env('TRANSAK_WIDGET_SESSION_URL', (env('TRANSAK_ENV', 'staging') === 'production' 
            ? 'https://api-gateway.transak.com/api/v2/auth/session' 
            : 'https://api-gateway-stg.transak.com/api/v2/auth/session')),
        'order_url' => env('TRANSAK_ORDER_URL', (env('TRANSAK_ENV', 'staging') === 'production' 
            ? 'https://api.transak.com/partners/api/v2/order' 
            : 'https://api-stg.transak.com/partners/api/v2/order')),
    ],

    'blockonomics' => [
        'api_key' => env('BLOCKONOMICS_API_KEY'),
        'callback_secret' => env('BLOCKONOMICS_CALLBACK_SECRET'),
        'match_callback' => env('BLOCKONOMICS_MATCH_CALLBACK', 'blockonomics/callback'),
        'new_address_url' => env('BLOCKONOMICS_NEW_ADDRESS_URL', 'https://www.blockonomics.co/api/new_address'),
    ],
    

];
