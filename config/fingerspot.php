<?php

return [
    'api_url' => env('FINGERSPOT_API_URL', 'https://developer.fingerspot.io/api'),
    'api_token' => env('FINGERSPOT_API_TOKEN', ''),

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url' => env('MIDTRANS_SNAP_URL', 'https://app.sandbox.midtrans.com/snap/snap.js'),
    ],

    'subscription' => [
        'price_per_month' => env('SUBSCRIPTION_PRICE_PER_MONTH', 50000),
    ],

    'verify_modes' => [
        1 => 'Finger',
        2 => 'Password',
        3 => 'Card/RFID',
        4 => 'Face',
        6 => 'Vein',
        7 => 'QR Code',
    ],

    'status_scan' => [
        0 => 'Scan In',
        1 => 'Scan Out',
        2 => 'Break Out',
        3 => 'Break In',
        4 => 'Overtime In',
        5 => 'Overtime Out',
    ],
];
