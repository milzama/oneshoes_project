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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'cashi' => [
        'api_key' => env('CASHI_API_KEY'),
        'webhook_secret' => env('CASHI_WEBHOOK_SECRET'),
        'base_url' => env('CASHI_BASE_URL', 'https://cashi.id'),
    ],

    'contact' => [
        'whatsapp_number' => env('CONTACT_WHATSAPP_NUMBER', '6281200000000'),
        'whatsapp_display' => env('CONTACT_WHATSAPP_DISPLAY', '081200000000'),
    ],

];
