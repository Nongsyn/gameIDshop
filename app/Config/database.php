<?php

$env = static function (string $key, string $default): string {
    $value = getenv($key);
    return $value === false ? $default : $value;
};

return [
    'host' => $env('DB_HOST', '127.0.0.1'),
    'port' => (int) $env('DB_PORT', '3306'),
    'database' => $env('DB_NAME', 'gameidshop'),
    'username' => $env('DB_USER', 'gameuser'),
    'password' => $env('DB_PASSWORD', 'gamepass123'),
    'charset' => $env('DB_CHARSET', 'utf8mb4'),
];
