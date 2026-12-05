<?php

return [
    // First dashboard account, created by AdminSeeder (read via config so it works after config:cache).
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
