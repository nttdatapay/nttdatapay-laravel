<?php

return [
    'merch_id' => env('ATOMPAY_MERCH_ID'),
    'client_secret' => env('ATOMPAY_CLIENT_SECRET'),
    'product' => env('ATOMPAY_PRODUCT'),
    'oauth_url' => env('ATOMPAY_OAUTH_URL'),
    'order_url' => env('ATOMPAY_ORDER_URL'),
    'req_enc_key' => env('ATOMPAY_REQ_ENC_KEY'),
    'resp_enc_key' => env('ATOMPAY_RESP_ENC_KEY'),
    'cust_email' => env('ATOMPAY_CUST_EMAIL'),
    'cust_mobile' => env('ATOMPAY_CUST_MOBILE'),
    'cust_acc_no' => env('ATOMPAY_CUST_ACC_NO'),
    'return_url' => env('ATOMPAY_RETURN_URL'),
    'txn_currency' => env('ATOMPAY_TXN_CURRENCY', 'INR'),
    'default_amount' => env('ATOMPAY_DEFAULT_AMOUNT', '10.00'),
    'udf1' => env('ATOMPAY_UDF1', ''),
    'udf2' => env('ATOMPAY_UDF2', ''),
    'udf3' => env('ATOMPAY_UDF3', ''),
    'udf4' => env('ATOMPAY_UDF4', ''),
    'udf5' => env('ATOMPAY_UDF5', ''),
    'cacert_path' => env('ATOMPAY_CACERT_PATH', 'atompay/cacert.pem'),
];
