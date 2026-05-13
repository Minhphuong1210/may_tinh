<?php

return [
    /*
    |--------------------------------------------------------------------------
    | VNPay Configuration
    |--------------------------------------------------------------------------
    | Sandbox: https://sandbox.vnpayment.vn/paymentv2/vpcpay.html
    | Production: https://pay.vnpay.vn/vpcpay.html
    */

    'tmn_code'    => env('VNPAY_TMN_CODE', 'DEMO0001'),
    'hash_secret' => env('VNPAY_HASH_SECRET', 'DEMOHASHDEMOHASHDEMOHASHDEMOHASHDEMOHAS'),
    'url'         => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'return_url'  => env('VNPAY_RETURN_URL', null), // null = auto from APP_URL
    'locale'      => 'vn', // vn or en
    'currency'    => 'VND',
];
