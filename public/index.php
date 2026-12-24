<?php

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(static function (Throwable $exception): void {
    error_log((string) $exception);
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
    }
    echo 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่ภายหลัง';
});

require_once __DIR__ . '/../app/Core/App.php';

Security::startSession();
$app = new App();
$app->run();