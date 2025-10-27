<?php
return [
    // نمونه پیکربندی برای NativePHP packaging
    'app_name' => 'NativePHP ToDo',
    'entry' => public_path('index.php'),
    'icons' => [
        resource_path('icons/icon-512.png'),
    ],
    'platforms' => ['windows','mac','linux']
];
