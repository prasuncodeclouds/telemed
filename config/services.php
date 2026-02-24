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

    'postmark'      => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend'        => [
        'key' => env('RESEND_KEY'),
    ],

    'ses'           => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack'         => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'doctornetwork' => [
        'mdi' => [
            "grant_type"    => "client_credentials",
            "client_id"     => env('MD_INTEGRATION_CLIENT_ID', null),
            "client_secret" => env('MD_INTEGRATION_CLIENT_SECRET', null),
            "scope"         => "*",
        ],
    ],
    'meta'          => [
        'pixel_id' => env('META_PIXEL_ID'),
        'access_token' => env('META_ACCESS_TOKEN'),
        'test_event_code' => env('META_TEST_EVENT_CODE'),
    ],
    'vrio' => [
        'key'           => env('VRIO_API_KEY'),
        'url'           => env('VRIO_API_URL'),
        'connection_id' => env('VRIO_CONNECTION_ID'),
        'campaign_id'   => env('VRIO_CAMPAIGN_ID'),
    ],
];
