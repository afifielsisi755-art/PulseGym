<?php
require_once __DIR__ . '/bootstrap.php';
/* Log in log in, Create account, Log out, ومن أنا */

function start_session_for(array $u): void {
    session_regenerate_id(true);      // معرّف session New in log in: يمنع session fixation
    $_SESSION['user'] = [
        'id'    => (int)$u['id'],
        'name'  => $u['name'],
        'email' => $u['email'],
        'role'  => $u['role'],
    ];
}

switch ($action) {
    case 'login':
        $v = required(['email', 'password']);
        $u = one('SELECT * FROM users WHERE email = ? AND active = 1', [strtolower($v['email'])]);
        if (!$u || !password_verify($v['password'], $u['password_hash'])) {
            fail('Incorrect email or password.', 401);
        }
        start_session_for($u);
        out(['ok' => true, 'name' => $u['name'], 'role' => $u['role'], 'home' => HOME[$u['role']]]);

    case 'register':
        $v = required(['name', 'email', 'phone', 'password']);
        if (!valid_email($v['email']))  fail('Please enter a valid email address.');
        if (!valid_phone($v['phone']))  fail('Phone number must be 11 digits and start with 01.');
        if (strlen($v['password']) < 6) fail('Password must be at least 6 characters.');
        if (val('SELECT COUNT(*) FROM users WHERE email = ?', [strtolower($v['email'])])) {
            fail('This email is already registered. Try logging in.');
        }
        $gender = inp('gender') === 'Male' ? 'Male' : 'Female';
        q("INSERT INTO users(name, email, password_hash, role, phone, gender) VALUES(?,?,?,'Member',?,?)",
          [$v['name'], strtolower($v['email']), password_hash($v['password'], PASSWORD_DEFAULT), $v['phone'], $gender]);
        $u = one('SELECT * FROM users WHERE id = ?', [db()->lastInsertId()]);
        start_session_for($u);
        out(['ok' => true, 'home' => HOME['Member']]);

    case 'logout':
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        out(['ok' => true]);

    case 'me':
        $s = need();
        out(['ok' => true, 'user' => one('SELECT id, name, email, role, phone, gender FROM users WHERE id = ?', [$s['id']])]);

    default:
        fail('Unknown action.', 404);
}
