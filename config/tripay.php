<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tripay Indonesia Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Tripay payment gateway integration
    |
    */

    /**
     * API Key from Tripay
     */
    'api_key' => env('TRIPAY_API_KEY', ''),

    /**
     * Private Key from Tripay
     */
    'private_key' => env('TRIPAY_PRIVATE_KEY', ''),

    /**
     * Merchant Code from Tripay
     */
    'merchant_code' => env('TRIPAY_MERCHANT_CODE', ''),

    /**
     * Sandbox Mode
     * Set to true for testing, false for production
     */
    'sandbox' => env('TRIPAY_SANDBOX', true),

    /**
     * API URL
     * Sandbox: https://tripay.co.id/api-sandbox
     * Production: https://tripay.co.id/api
     */
    'api_url' => env('TRIPAY_API_URL', 'https://tripay.co.id/api-sandbox'),

    /**
     * Callback URL
     * Set this in .env file with full URL, e.g., https://yourdomain.com/tripay/callback
     * Or leave empty to use url() helper in controller
     */
    'callback_url' => env('TRIPAY_CALLBACK_URL', ''),

    /**
     * Return URL (Redirect after payment)
     * Set this in .env file with full URL, e.g., https://yourdomain.com/tripay/return
     * Or leave empty to use url() helper in controller
     */
    'return_url' => env('TRIPAY_RETURN_URL', ''),

    /**
     * Supported Payment Methods
     * Tripay supports various payment methods like Virtual Account, E-Wallet, etc.
     */
    'payment_methods' => [
        'BRIVA' => 'BRI Virtual Account',
        'BNIVA' => 'BNI Virtual Account',
        'MANDIRIVA' => 'Mandiri Virtual Account',
        'BCAVA' => 'BCA Virtual Account',
        'PERMATAVA' => 'Permata Virtual Account',
        'ALFAMART' => 'Alfamart',
        'INDOMARET' => 'Indomaret',
        'OVO' => 'OVO',
        'DANA' => 'DANA',
        'LINKAJA' => 'LinkAja',
        'SHOPEEPAY' => 'ShopeePay',
        'QRIS' => 'QRIS',
    ],

    /**
     * Currency Code (IDR for Indonesia)
     */
    'currency' => env('TRIPAY_CURRENCY', 'IDR'),
];

