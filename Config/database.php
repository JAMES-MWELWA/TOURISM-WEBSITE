
<?php

/**
 * Tourism Website
 * Database configuration and PDO connection.
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // Database connection settings
    $host = '127.0.0.1';
    $port = 3306;
    $database = 'Tourism_website';
    $username = 'root';

    // Enter your actual MySQL application password locally.
    $password = 'james';

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
    } catch (PDOException $exception) {
        error_log('database connection error: ' . $exception->getMessage());

        throw new RuntimeException(
            'Unable to connect to the database. Check your database configuration.'
        );
    }

    return $pdo;
}