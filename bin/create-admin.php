<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../app/Core/Database.php';

$username = getenv('ADMIN_USERNAME');
$password = getenv('ADMIN_PASSWORD');
if ($username === false || !preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    fwrite(STDERR, "Set ADMIN_USERNAME to a 3-50 character username (a-z, 0-9, _).\n");
    exit(1);
}
if ($password === false || strlen($password) < 8) {
    fwrite(STDERR, "Set ADMIN_PASSWORD to a password with at least 8 characters.\n");
    exit(1);
}

$db = Database::connect();
$statement = $db->prepare(
    "INSERT INTO users (username, password_hash, role)
     VALUES (:username, :password_hash, 'admin')"
);
try {
    $statement->execute([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        fwrite(STDERR, "That username already exists; choose a different admin username.\n");
        exit(1);
    }
    throw $exception;
}

fwrite(STDOUT, "Admin account created.\n");
