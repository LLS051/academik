<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Demo Quick Access
    |--------------------------------------------------------------------------
    |
    | When enabled, the login screen lets anyone sign in to the read-only demo
    | student without a password. The demo staff accounts always need one.
    |
    */

    'quick_access' => (bool) env('DEMO_QUICK_ACCESS', false),

    /*
    |--------------------------------------------------------------------------
    | Demo Accounts Password
    |--------------------------------------------------------------------------
    |
    | Password given to the demo accounts by the DemoUserSeeder in the local
    | environment, the only one with demo staff accounts. When it is not set,
    | a random one is used.
    |
    */

    'password' => env('DEMO_PASSWORD'),

];
