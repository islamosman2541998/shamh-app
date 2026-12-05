<?php

return [
    // First dashboard account, created by AdminSeeder (read via config so it works after config:cache).
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Comma-separated proxy IPs/CIDRs, or "*" (e.g. behind Cloudflare) so visitor IPs are real.
    'trusted_proxies' => env('TRUSTED_PROXIES'),
];
