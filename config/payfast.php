<?php

return [
    'mode' => env('PAYFAST_MODE', 'sandbox'),

    'merchant_id' => env('PAYFAST_MERCHANT_ID'),
    'merchant_key' => env('PAYFAST_MERCHANT_KEY'),
    'passphrase' => env('PAYFAST_PASSPHRASE'),

    'sandbox_url' => 'https://sandbox.payfast.co.za/eng/process',
    'live_url' => 'https://www.payfast.co.za/eng/process',
];