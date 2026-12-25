<?php
/* PulseGym - database connection.
   Locally it falls back to the XAMPP defaults (user "root", no password).
   On a host, set environment variables instead of editing this file:
   Railway's MySQL service provides MYSQLHOST, MYSQLPORT, MYSQLDATABASE,
   MYSQLUSER and MYSQLPASSWORD; DB_* is accepted as a generic alternative. */

function env_or(string $key, string $fallback): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $fallback : $v;
}

if (!defined('DB_HOST')) define('DB_HOST', env_or('MYSQLHOST', env_or('DB_HOST', '127.0.0.1')));
if (!defined('DB_PORT')) define('DB_PORT', env_or('MYSQLPORT', env_or('DB_PORT', '3306')));
if (!defined('DB_NAME')) define('DB_NAME', env_or('MYSQLDATABASE', env_or('DB_NAME', 'pulsegym_db')));
if (!defined('DB_USER')) define('DB_USER', env_or('MYSQLUSER', env_or('DB_USER', 'root')));
if (!defined('DB_PASS')) define('DB_PASS', env_or('MYSQLPASSWORD', env_or('DB_PASS', '')));

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}
