<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    */
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
        'is_3ds' => env('MIDTRANS_IS_3DS', true),
        'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js',
    ],

    /*
    |--------------------------------------------------------------------------
    | Order Expiry
    |--------------------------------------------------------------------------
    | How many hours before an unpaid order expires.
    */
    'expiry_hours' => env('PAYMENT_EXPIRY_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | Refund Policy
    |--------------------------------------------------------------------------
    | Maximum days after payment to allow refund requests.
    */
    'refund_window_days' => env('PAYMENT_REFUND_WINDOW_DAYS', 7),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    'rate_limit' => [
        'checkout_per_minute' => env('RATE_LIMIT_CHECKOUT', 10),
        'webhook_per_minute' => env('RATE_LIMIT_WEBHOOK', 200),
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */
    'currency' => 'IDR',

    /*
    |--------------------------------------------------------------------------
    | Webhook
    |--------------------------------------------------------------------------
    */
    'webhook' => [
        'midtrans_ips' => [
            // Midtrans production notification IP whitelist
            '202.152.202.111',
            '202.152.202.148',
            '202.152.202.149',
            '202.152.202.150',
            // Sandbox (allow all in dev)
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | QRIS Configuration
    |--------------------------------------------------------------------------
    | provider: 'mock'   → sandbox/demo mode (no real API calls)
    |           'tripay' → Tripay QRIS (https://tripay.co.id/developer)
    |
    | Set QRIS_PROVIDER=mock in .env for local development.
    | For production, set QRIS_PROVIDER=tripay and fill in credentials.
    */
    'qris' => [
        'provider'       => env('QRIS_PROVIDER', 'mock'),
        'api_key'        => env('TRIPAY_API_KEY', ''),
        'private_key'    => env('TRIPAY_PRIVATE_KEY', ''),
        'merchant_code'  => env('TRIPAY_MERCHANT_CODE', ''),
        'base_url'       => env('TRIPAY_BASE_URL', 'https://tripay.co.id/api'),
        // Expiry in minutes for QRIS code
        'expiry_minutes' => env('QRIS_EXPIRY_MINUTES', 15),
    ],
];
