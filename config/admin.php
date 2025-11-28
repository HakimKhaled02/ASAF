<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Credentials
    |--------------------------------------------------------------------------
    |
    | Fixed credentials for admin login. These can be overridden in .env file.
    |
    */

    'email' => env('ADMIN_EMAIL', 'admin@asaf.edu.my'),
    'password' => env('ADMIN_PASSWORD', 'admin123'),

    /*
    |--------------------------------------------------------------------------
    | Password Reset
    |--------------------------------------------------------------------------
    |
    | Configuration for password reset functionality.
    |
    */

    'reset_password' => env('ADMIN_RESET_PASSWORD', 'admin123'),
];

