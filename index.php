<?php
header('Content-Type: application/json');

try {
    $dsn = "pgsql:host=db;port=5432;dbname=payment_core;";
    $pdo = new PDO($dsn, 'payment_user', 'secret_password', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $version = $pdo->query('SELECT version()')->fetchColumn();

    echo json_encode([
        'status' => 'ok',
        'php_version' => PHP_VERSION,
        'database' => 'connected',
        'pg_version' => $version
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
