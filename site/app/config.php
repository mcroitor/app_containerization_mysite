<?php

declare(strict_types=1);

$config = [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'database',
        'name' => getenv('DB_NAME') ?: 'mysite',
        'user' => getenv('DB_USER') ?: 'app',
        'password' => getenv('DB_PASSWORD') ?: 'app_password',
    ],
];

$passwordFile = getenv('DB_PASSWORD_FILE');
if (is_string($passwordFile) && $passwordFile !== '' && is_readable($passwordFile)) {
    $config['db']['password'] = trim((string) file_get_contents($passwordFile));
}

return $config;
