<?php

return [
    'default_image' => env('SHARE_DEFAULT_IMAGE', 'https://storage.googleapis.com/liendoan-new/storage/images/chuc-mung-le-khai-giang-khoa-dao-tao-huong-dan-vien-the-hinh-fitness-122025-1766412670.webp'),
    'public_origin' => env('SHARE_PUBLIC_ORIGIN', 'https://liendoancutathehinhhcm.com.vn'),
    'quality' => 82,
    'allowed_hosts' => array_values(array_filter(array_map('trim', explode(',', (string) env('SHARE_ALLOWED_HOSTS', ''))))),
];
