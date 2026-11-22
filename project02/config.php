<?php
return [
    'db' => [
        'dsn' => 'mysql:host=localhost;dbname=online_library;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ],
    'base_url' => 'http://localhost/lab/project02',
    'mail' => [
        'gmail_user' => '',
        'gmail_app_password' => '',
        'from_name' => 'Онлайн номын сан',
    ],
    'redis' => ['host' => '127.0.0.1', 'port' => 6379],
    'rules' => [
        'signup_bonus' => 50000,
        'rent_fee' => 3500,
        'late_fee_per_day' => 4000,
        'reservation_hours' => 24,
        'rental_days' => 7,
        'extension_days' => 7,
    ],
];
