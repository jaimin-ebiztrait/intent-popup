<?php

// return [

//     /*
//     |--------------------------------------------------------------------------
//     | Cross-Origin Resource Sharing (CORS) Configuration
//     |--------------------------------------------------------------------------
//     |
//     | Here you may configure your settings for cross-origin resource sharing
//     | or "CORS". This determines what cross-origin operations may execute
//     | in web browsers. You are free to adjust these settings as needed.
//     |
//     | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
//     |
//     */

//     'paths' => ['api/*', 'sanctum/csrf-cookie'],

//     'allowed_methods' => ['*'],

//     'allowed_origins' => ['*'],

//     'allowed_origins_patterns' => [],

//     'allowed_headers' => ['*'],

//     'exposed_headers' => [],

//     'max_age' => 0,

//     'supports_credentials' => false,

// ];


return [

    /*
    |--------------------------------------------------------------------------
    | Laravel CORS Configuration
    |--------------------------------------------------------------------------
    */

    // Shopify se call accept karne ke liye endpoint path define karo
    'paths' => [
        'api/*',      // Laravel API routes
        'popup/*',    // Aapka popup form submit route
        'sanctum/csrf-cookie',
    ],

    // Allowed methods (Shopify mostly GET + POST use karega)
    'allowed_methods' => ['*'],

    // Sirf aapke Shopify store ko allow kare
    'allowed_origins' => [
        'https://ebiztrain-demo.myshopify.com',
    ],

    // Agar multiple subdomains add karne hai:
    // 'allowed_origins_patterns' => ['/^https:\/\/.*\.myshopify\.com$/'],

    // Headers jo Shopify bhejega (Authorization, Content-Type, X-Requested-With, etc.)
    'allowed_headers' => ['*'],

    // Agar cookies/session nahi bhejni hai to false rakho
    'supports_credentials' => false,

    // Response me expose karne wale headers (zyada zaroorat nahi hoti)
    'exposed_headers' => [],

    // Browser preflight (OPTIONS) response cache time
    'max_age' => 0,

];
