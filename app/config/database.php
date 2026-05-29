<?php

declare(strict_types=1);

return [
    'host' => getenv('STUCA_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('STUCA_DB_PORT') ?: '3306',
    'database' => getenv('STUCA_DB_NAME') ?: 'stuca',
    'username' => getenv('STUCA_DB_USER') ?: 'root',
    'password' => getenv('STUCA_DB_PASS') ?: '',
    'charset' => 'utf8mb4',
];
