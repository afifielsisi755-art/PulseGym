<?php
/* PulseGym — database connection (XAMPP default: user "root" with no password) */
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'pulsegym_db';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errors throw instead of failing silently
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                  // real server-side prepared statements
            ]
        );
    }
    return $pdo;
}
