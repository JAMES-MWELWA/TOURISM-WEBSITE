<?php
require_once __DIR__ . '/Config/databsae.php';

try {
    $pdo = db();
    $pdo->query('SELECT 1');
    echo 'Database connection successful.';
} catch (Throwable $error) {
    echo 'Connection failed: ' . htmlspecialchars($error->getMessage());
}