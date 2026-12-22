<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner
    |--------------------------------------------------------------------------
    |
    | The OwnerSeeder uses these values to create the one account that is
    | allowed to manage projects. Set them in your .env file.
    |
    */

    'owner' => [
        'name' => env('OWNER_NAME', 'Portfolio Owner'),
        'email' => env('OWNER_EMAIL'),
        'password' => env('OWNER_PASSWORD'),
    ],

];
