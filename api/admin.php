<?php
require_once __DIR__ . '/bootstrap.php';
/* للمدير فقط: plans, Members, المدربون, وأرقام التقرير */

$s = need('Manager');

switch ($action) {
    case 'plans':
        out(['ok' => true, 'plans' => all(
            'SELECT p.*, (SELECT COUNT(*) FROM memberships m WHERE m.plan_id = p.id) AS sold
             FROM plans p ORDER BY p.price')]);

    case 'plan_save':
        $v = required(['name', 'price', 'duration_days']);
        if (!is_numeric($v['price']) || (float)$v['price'] < 0) fail('Price must be a number.');
        $days = (int)$v['duration_days'];
        if ($days < 1 || $days > 730) fail('Duration must be between 1 and 730 days.');
        $sessions = max(0, (int)inp('sessions_included', 0));
        $desc = mb_substr(trim((string)inp('description')), 0, 255);

        if ((int)inp('id', 0) > 0) {
            q('UPDATE plans SET name = ?, price = ?, duration_days = ?, sessions_included = ?, description = ? WHERE id = ?',
              [$v['name'], (float)$v['price'], $days, $sessions, $desc, (int)inp('id')]);
            out(['ok' => true, 'message' => 'Plan updated.']);
        }
        q('INSERT INTO plans(name, price, duration_days, sessions_included, description) VALUES(?,?,?,?,?)',
          [$v['name'], (float)$v['price'], $days, $sessions, $desc]);
        out(['ok' => true, 'message' => 'Plan added.']);

    case 'plan_toggle':
        $v = required(['id']);
        q('UPDATE plans SET active = 1 - active WHERE id = ?', [(int)$v['id']]);
        out(['ok' => true, 'message' => 'Plan availability updated.']);

    case 'members':
        out(['ok' => true, 'members' => all(
            "SELECT u.id, u.name, u.email, u.phone, u.active, u.created_at,
                    (SELECT p.name FROM memberships m JOIN plans p ON p.id = m.plan_id
                      WHERE m.member_id = u.id AND m.status = 'Active' AND m.ends_on >= CURDATE()
                      ORDER BY m.ends_on DESC LIMIT 1) AS plan_name,
                    (SELECT m.ends_on FROM memberships m
                      WHERE m.member_id = u.id AND m.status = 'Active' AND m.ends_on >= CURDATE()
                      ORDER BY m.ends_on DESC LIMIT 1) AS ends_on,
                    (SELECT COUNT(*) FROM sessions s WHERE s.member_id = u.id AND s.status = 'Booked' AND s.starts_at >= NOW()) AS upcoming,
                    (SELECT COUNT(*) FROM sessions s WHERE s.member_id = u.id AND s.status = 'Completed') AS done,
                    (SELECT COALESCE(SUM(pay.amount), 0) FROM payments pay WHERE pay.member_id = u.id AND pay.status = 'Paid') AS spent
             FROM users u WHERE u.role = 'Member' ORDER BY u.name")]);

    case 'member_toggle':
        $v = required(['id']);
        q("UPDATE users SET active = 1 - active WHERE id = ? AND role = 'Member'", [(int)$v['id']]);
        out(['ok' => true, 'message' => 'Member status updated.']);

    case 'trainers':
        out(['ok' => true, 'trainers' => all(
            "SELECT u.id, u.name, u.email, u.phone, u.active, t.specialty, t.bio, t.session_fee,
                    (SELECT COUNT(*) FROM sessions s WHERE s.trainer_id = u.id AND s.status = 'Booked' AND s.starts_at >= NOW()) AS upcoming,
                    (SELECT COUNT(*) FROM sessions s WHERE s.trainer_id = u.id AND s.status = 'Completed') AS done
             FROM users u LEFT JOIN trainer_profiles t ON t.user_id = u.id
             WHERE u.role = 'Trainer' ORDER BY u.name")]);

    case 'trainer_add':
        $v = required(['name', 'email', 'phone', 'specialty']);
        if (!valid_email($v['email'])) fail('Please enter a valid email address.');
        if (!valid_phone($v['phone'])) fail('Phone number must be 11 digits and start with 01.');
        if (val('SELECT COUNT(*) FROM users WHERE email = ?', [strtolower($v['email'])])) fail('This email is already registered.');
        $fee = is_numeric(inp('session_fee', 0)) ? (float)inp('session_fee') : 0.0;
        $pdo = db();
        $pdo->beginTransaction();
        try {
            q("INSERT INTO users(name, email, password_hash, role, phone) VALUES(?,?,?,'Trainer',?)",
              [$v['name'], strtolower($v['email']), password_hash('123456', PASSWORD_DEFAULT), $v['phone']]);
            $id = (int)$pdo->lastInsertId();
            q('INSERT INTO trainer_profiles(user_id, specialty, bio, session_fee) VALUES(?,?,?,?)',
              [$id, $v['specialty'], mb_substr(trim((string)inp('bio')), 0, 255), $fee]);
            $pdo->commit();
            out(['ok' => true, 'message' => 'Added ' . $v['name'] . ' — initial password: 123456']);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }

    case 'trainer_update':
        $v = required(['id', 'specialty']);
        $id = (int)$v['id'];
        $fee = is_numeric(inp('session_fee', 0)) ? (float)inp('session_fee') : 0.0;
        q('UPDATE trainer_profiles SET specialty = ?, bio = ?, session_fee = ? WHERE user_id = ?',
          [$v['specialty'], mb_substr(trim((string)inp('bio')), 0, 255), $fee, $id]);
        q("UPDATE users SET active = ? WHERE id = ? AND role = 'Trainer'", [inp('active') === '0' ? 0 : 1, $id]);
        out(['ok' => true, 'message' => 'Trainer details updated.']);

    /* نداء one لصفحة Reports: all Number استعلام, لا عدّاد مخزّن */
    case 'report':
        $from = (string)inp('from', date('Y-m-01'));
        $to   = (string)inp('to', date('Y-m-t'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            fail('Dates must use YYYY-MM-DD format, for example 2026-12-01.');
        }
        $range = [$from . ' 00:00:00', $to . ' 23:59:59'];
        out([
            'ok'   => true,
            'from' => $from,
            'to'   => $to,
            'totals' => [
                'revenue'        => (float)val("SELECT COALESCE(SUM(amount),0) FROM payments
                                               WHERE status = 'Paid' AND paid_at BETWEEN ? AND ?", $range),
                'payments'       => (int)val("SELECT COUNT(*) FROM payments
                                             WHERE status = 'Paid' AND paid_at BETWEEN ? AND ?", $range),
                'failed'         => (int)val("SELECT COUNT(*) FROM payments
                                             WHERE status = 'Failed' AND paid_at BETWEEN ? AND ?", $range),
                'sessions'       => (int)val("SELECT COUNT(*) FROM sessions WHERE starts_at BETWEEN ? AND ?", $range),
                'completed'      => (int)val("SELECT COUNT(*) FROM sessions
                                             WHERE status = 'Completed' AND starts_at BETWEEN ? AND ?", $range),
                'new_members'    => (int)val("SELECT COUNT(*) FROM users
                                             WHERE role = 'Member' AND created_at BETWEEN ? AND ?", $range),
                'active_members' => (int)val("SELECT COUNT(DISTINCT member_id) FROM memberships
                                              WHERE status = 'Active' AND ends_on >= CURDATE()"),
            ],
            'by_plan' => all("SELECT p.name, COUNT(m.id) AS sold, COALESCE(SUM(p.price),0) AS value
                              FROM memberships m JOIN plans p ON p.id = m.plan_id
                              WHERE m.created_at BETWEEN ? AND ?
                              GROUP BY p.id, p.name ORDER BY value DESC", $range),
            'by_trainer' => all("SELECT u.name, COUNT(s.id) AS total,
                                        COALESCE(SUM(s.status = 'Completed'),0) AS done,
                                        COALESCE(SUM(s.status = 'Cancelled'),0) AS cancelled
                                 FROM users u LEFT JOIN sessions s
                                   ON s.trainer_id = u.id AND s.starts_at BETWEEN ? AND ?
                                 WHERE u.role = 'Trainer'
                                 GROUP BY u.id, u.name ORDER BY total DESC", $range),
            'by_month' => all("SELECT DATE_FORMAT(paid_at, '%Y-%m') AS month, COALESCE(SUM(amount),0) AS revenue
                               FROM payments WHERE status = 'Paid' AND paid_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                               GROUP BY month ORDER BY month"),
        ]);

    default:
        fail('Unknown action.', 404);
}
