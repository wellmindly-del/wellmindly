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

    'resend' => [
        'key' => env('RESEND_KEY'),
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
    'zoom' => [
    'client_id' => env('ZOOM_CLIENT_ID','mTmRpqaSpWz0izSqDaVYg'),
    'client_secret' => env('ZOOM_CLIENT_SECRET','SatTUqYv3Zgl3ZtL1bbpROhpt8Bh34Bn'),
    'account_id' => env('ZOOM_ACCOUNT_ID','zw7iCeqsQr6bIojakdfLrg'),
    ],

    'openai' => [
        'key' => env('OPENAI_KEY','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'),
    ],

    'zoom' => [
        'webhook_secret' => env('ZOOM_WEBHOOK_SECRET'),
    ],

];
