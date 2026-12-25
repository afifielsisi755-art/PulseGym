<?php
/* TEMPORARY one-off setup: imports database.sql into the database the app is
   already configured to use. Removed immediately after it runs. */
require __DIR__ . '/config/db.php';

if (($_GET['token'] ?? '') !== 'pgimport7f3a91') {
    http_response_code(404);
    exit('not found');
}

$sql = file_get_contents(__DIR__ . '/database.sql');
// The host creates the database; drop the lines that would create it again.
$sql = preg_replace('/^\s*(DROP\s+DATABASE|CREATE\s+DATABASE|USE)\b[^;]*;/mi', '', $sql);

$pdo = db();
$pdo->exec($sql);
$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
$users  = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
header('Content-Type: text/plain');
echo "ok tables=" . implode(',', $tables) . " users=" . $users;
