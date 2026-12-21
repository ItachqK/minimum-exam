<?php

$presets = [

    'v5-2026' => [
        'user' => [
            'table' => 'users',
            'key' => 'id',
            'login' => 'login',
            'password' => 'password',
            'name' => 'fullName',
            'phone' => 'phone',
            'email' => 'e_mail',
            'role' => 'role',
            'admin' => 'admin',
            'timestamps' => false,
            'extra' => [],
        ],

        'catalog' => ['table' => 'courses', 'key' => 'id', 'title' => 'nameCourse'],
        'status' => ['table' => 'statuses', 'key' => 'id', 'title' => 'nameStatus'],

        'application' => [
            'table' => 'applications',
            'key' => 'id',
            'user_fk' => 'id_user',
            'catalog_fk' => 'id_course',
            'date' => 'startDate',
            'payment' => 'payMethod',
            'status_fk' => 'id_status',
            'comment' => null,
            'timestamps' => false,
            'extra' => [],
        ],

        'payments' => ['наличными', 'банковской картой'],

        'review' => [
            'table' => 'reviews',
            'application_fk' => 'id_application',
            'text' => 'textReview',
            'date' => 'dateReview',
            'max' => 255,
        ],

        'admin' => [
            'login' => 'Admin26',
            'password' => 'Demo20',
            'name' => 'Администратор портала',
            'phone' => '8(343)200-18-14',
            'email' => 'admin@example.ru',
        ],

        'labels' => [
            'catalog' => 'Курс',
            'date' => 'Дата начала',
            'application' => 'Заявка',
            'application_plural' => 'Заявки',
        ],
    ],

    // Второй вариант добавляется копией массива с другими именами.
    'custom' => [ /* ... */ ],
];

$preset = env('SITE_PRESET', 'v5-2026');

return array_merge(
    ['preset' => $preset, 'presets' => array_keys($presets)],
    $presets[$preset] ?? $presets['v5-2026']
);
