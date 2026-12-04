<?php

/*
 * This file is part of the Laravel Rave package.
 *
 * (c) templatecookie.com - Zakir Hossen <templatecookie@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

return [

    'default_language' => env('APP_DEFAULT_LANGUAGE'),
    'timezone' => env('APP_TIMEZONE'),
    'currency' => env('APP_CURRENCY', 'USD'),
    'currency_symbol' => env('APP_CURRENCY_SYMBOL', '$'),
    'currency_symbol_position' => env('APP_CURRENCY_SYMBOL_POSITION', 'left'),

    'set_ip_based_location' => true,

    'paypal_sandbox_client_id' => env('PAYPAL_SANDBOX_CLIENT_ID', ''),
    'paypal_sandbox_secret' => env('PAYPAL_SANDBOX_CLIENT_SECRET', ''),
    'paypal_live_client_id' => env('PAYPAL_LIVE_CLIENT_ID', ''),
    'paypal_live_secret' => env('PAYPAL_LIVE_CLIENT_SECRET', ''),
    'paypal_mode' => env('PAYPAL_MODE', 'sandbox'),
    'paypal_active' => env('PAYPAL_ACTIVE', false),

    'stripe_key' => env('STRIPE_KEY', ''),
    'stripe_secret' => env('STRIPE_SECRET', ''),
    'stripe_active' => env('STRIPE_ACTIVE', false),

    'razorpay_key' => env('RAZORPAY_KEY', ''),
    'razorpay_secret' => env('RAZORPAY_SECRET', ''),
    'razorpay_active' => env('RAZORPAY_ACTIVE', false),

    'paystack_key' => env('PAYSTACK_SECRET_KEY', ''),
    'paystack_secret' => env('PAYSTACK_PUBLIC_KEY', ''),
    'paystack_payment_url' => env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co'),
    'paystack_merchant' => env('MERCHANT_EMAIL', ''),
    'paystack_active' => env('PAYSTACK_ACTIVE', false),

    'ssl_id' => env('STORE_ID', ''),
    'ssl_pass' => env('STORE_PASSWORD', ''),
    'ssl_active' => env('SSLCOMMERZ_ACTIVE', false),
    'ssl_mode' => env('SSLCOMMERZ_MODE', 'sandbox'),

    'flw_public_key' => env('FLW_PUBLIC_KEY', ''),
    'flw_secret' => env('FLW_SECRET_KEY', ''),
    'flw_secret_hash' => env('FLW_SECRET_HASH', ''),
    'flw_active' => env('FLW_ACTIVE', false),

    'im_key' => env('IM_API_KEY', ''),
    'im_secret' => env('IM_AUTH_TOKEN', ''),
    'im_url' => env('IM_URL', 'https://test.instamojo.com/api/1.1/'),
    'im_active' => env('IM_ACTIVE', false),

    'midtrans_merchat_id' => env('MIDTRANS_MERCHAT_ID', ''),
    'midtrans_client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'midtrans_server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'midtrans_active' => env('MIDTRANS_ACTIVE', false),
    'midtrans_live_mode' => env('MIDTRANS_LIVE_MODE', false),

    'mollie_key' => env('MOLLIE_KEY', ''),
    'mollie_active' => env('MOLLIE_ACTIVE', false),

    'google_analytics' => env('GOOGLE_ANALYTICS_ID', ''),
    'google_analytics_status' => env('GOOGLE_ANALYTICS_STATUS', false),

    'indeed_id' => env('INDEED_ID', ''),
    'indeed_limit' => env('INDEED_LIMIT', '10'),

    'careerjet_id' => env('CARRERJET_ID', ''),
    'careerjet_default_locale' => env('CARRERJET_DEFAULT_LOCALE', 'en_BD'),
    'careerjet_limit' => env('CARRERJET_LIMIT', '10'),

    'default_job_provider' => env('DEFAULT_JOB_PROVIDER', 'careerjet'),

    'pusher_app_id' => env('PUSHER_APP_ID'),
    'pusher_app_key' => env('PUSHER_APP_KEY'),
    'pusher_app_secret' => env('PUSHER_APP_SECRET'),
    'pusher_host' => env('PUSHER_HOST'),
    'pusher_port' => env('PUSHER_PORT'),
    'pusher_schema' => env('PUSHER_SCHEME', 'https'),
    'pusher_app_cluster' => env('PUSHER_APP_CLUSTER'),

    'Iyzipay_api_key' => env('IYZIPAY_API_KEY', ''),
    'Iyzipay_api_secret' => env('IYZIPAY_API_SECRET', ''),
    'Iyzipay_active' => env('IYZIPAY_ACTIVE', false),
    'Iyzipay_base_url' => env('IYZIPAY_BASE_URL', 'https://sandbox-api.iyzipay.com'),
    'Iyzipay_live_mode' => env('IYZIPAY_LIVE_MODE', false),

    'map_show' => true,

];
