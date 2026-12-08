<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@wikramahotel.test'),
        'password' => env('ADMIN_PASSWORD'),
    ],
    'cafe_staff' => [
        'name' => env('CAFE_STAFF_NAME', 'Penjaga Cafe Wikrama'),
        'email' => env('CAFE_STAFF_EMAIL', 'cafe@wikramahotel.test'),
        'password' => env('CAFE_STAFF_PASSWORD'),
    ],
];
