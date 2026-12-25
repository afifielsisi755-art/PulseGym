<?php
declare(strict_types=1);
/* PulseGym — الأساس الذي تشترك فيه all الـ API:
   الجلسة, قاعدة البيانات, ردود JSON, حماية الأدوار, ودوال الاستعلام. */
require_once __DIR__ . '/../includes/common.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

/* مكان one للأخطاء not المتوقعة: لا نكشف تفاصيل السيرفر للمستخدم */
set_exception_handler(function (Throwable $e): void {
    http_response_code(500);
    $msg = $e instanceof PDOException
        ? 'Database error. Import database.sql and check config/db.php.'
        : 'An unexpected server error occurred.';
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
});

function out(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $message, int $code = 400): void {
    out(['ok' => false, 'error' => $message], $code);
}

/* جسم الطلب: JSON from fetch or فورم عادي */
function body(): array {
    static $b = null;
    if ($b === null) {
        $raw  = (string)file_get_contents('php://input');
        $json = json_decode($raw, true);
        $b = is_array($json) ? $json : $_POST;
    }
    return $b;
}

function inp(string $key, $default = '') {
    $b = body();
    return $b[$key] ?? $_GET[$key] ?? $default;
}

/* حماية الدور: 401 لو مش Joined, 403 لو الدور not مسموح */
function need(string ...$roles): array {
    $u = $_SESSION['user'] ?? null;
    if (!$u) fail('Please log in first.', 401);
    if ($roles && !in_array($u['role'], $roles, true)) fail('Your role is not allowed to perform this action.', 403);
    return $u;
}

/* Always prepared statements, None دمج نصوص: هذا ما يمنع SQL injection */
function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
function all(string $sql, array $params = []): array { return q($sql, $params)->fetchAll(); }
function one(string $sql, array $params = []): ?array {
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}
function val(string $sql, array $params = []) { return q($sql, $params)->fetchColumn(); }

function required(array $keys): array {
    $out = [];
    foreach ($keys as $k) {
        $v = trim((string)inp($k));
        if ($v === '') fail('Please fill in all required fields.');
        $out[$k] = $v;
    }
    return $out;
}

function valid_email(string $e): bool { return (bool)filter_var($e, FILTER_VALIDATE_EMAIL); }
function valid_phone(string $p): bool { return (bool)preg_match('/^01\d{9}$/', $p); }
function valid_datetime(string $d): bool {
    return (bool)preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $d) && strtotime($d) !== false;
}

/* Membership الساري Now, إن وُجد */
function current_membership(int $memberId): ?array {
    return one("SELECT m.*, p.name AS plan_name, p.price, p.sessions_included
                 FROM memberships m JOIN plans p ON p.id = m.plan_id
                 WHERE m.member_id = ? AND m.status = 'Active' AND m.ends_on >= CURDATE()
                 ORDER BY m.ends_on DESC LIMIT 1", [$memberId]);
}

/* PG-1001 then PG-1002 … داخل معاملة المستدعي */
function next_invoice_no(): string {
    $last = (string)val("SELECT invoice_no FROM payments ORDER BY id DESC LIMIT 1");
    $n = $last ? (int)substr($last, 3) + 1 : 1001;
    return 'PG-' . $n;
}

$action = (string)inp('action');
