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

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

    // Service Colissimo
    'colissimo' => [
        'api_url' => env('COLISSIMO_API_URL', 'https://ws.colissimo.fr'),
        'account_number' => env('COLISSIMO_ACCOUNT_NUMBER'),
        'api_key' => env('COLISSIMO_API_KEY'),
        'contract_number' => env('COLISSIMO_CONTRACT_NUMBER'),
    ],

    // Service Chronopost
    'chronopost' => [
        'api_url' => env('CHRONOPOST_API_URL', 'https://ws.chronopost.fr'),
        'account_number' => env('CHRONOPOST_ACCOUNT_NUMBER'),
        'api_key' => env('CHRONOPOST_API_KEY'),
        'contract_number' => env('CHRONOPOST_CONTRACT_NUMBER'),
    ],

    // Service Mondial Relay
'mondial_relay' => [
    'api_url' => env('MONDIAL_RELAY_API_URL', 'https://api.mondialrelay.com'),
    'shop_id' => env('MONDIAL_RELAY_SHOP_ID'),
    'api_key' => env('MONDIAL_RELAY_API_KEY'),
    'country' => env('MONDIAL_RELAY_COUNTRY', 'FR'),
],



];
