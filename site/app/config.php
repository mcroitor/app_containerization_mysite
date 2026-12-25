<?php

declare(strict_types=1);

$passwordFile = getenv('DB_PASSWORD_FILE');

if (!is_string($passwordFile) || $passwordFile === '') {
    throw new RuntimeException('DB_PASSWORD_FILE is not configured');
}

if (!is_readable($passwordFile)) {
    throw new RuntimeException('Database password file is not readable');
}

$password = file_get_contents($passwordFile);
if ($password === false || trim($password) === '') {
    throw new RuntimeException('Database password is not available');
}

$config = [
    'db' => [
        'dsn' => sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST') ?: 'database',
            getenv('DB_NAME') ?: 'mysite'
        ),
        'username' => getenv('DB_USER') ?: 'app',
        'password' => rtrim($password, "\r\n"),
    ],
    'site' => [
        'name' => 'mysite',
        'description' => 'Учебный сайт курса «Виртуализация и контейнеризация»',
    ],
];

return $config;
