<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Account
    |--------------------------------------------------------------------------
    |
    | Credentials for the single admin user, consumed by AdminUserSeeder.
    | They are read from the environment and never hardcoded; there is no
    | public registration route (api spec, Fase 0 §6).
    |
    */

    'name' => env('ADMIN_NAME', 'Admin'),

    'email' => env('ADMIN_EMAIL'),

    'password' => env('ADMIN_PASSWORD'),

];
