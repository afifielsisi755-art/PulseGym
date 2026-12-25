<?php
require_once __DIR__ . '/bootstrap.php';
/* المدربون, حجز session, الإلغاء, وجدول Trainer */

switch ($action) {
    case 'trainers':
        need('Member');
        out(['ok' => true, 'trainers' => all(
            "SELECT u.id, u.name, t.specialty, t.bio, t.session_fee
             FROM users u JOIN trainer_profiles t ON t.user_id = u.id
             WHERE u.role = 'Trainer' AND u.active = 1 ORDER BY u.name")]);

    /* sessions Member نفسه */
    case 'mine':
        $s = need('Member');
        out(['ok' => true, 'sessions' => all(
            "SELECT s.*, u.name AS trainer_name, t.specialty
             FROM sessions s
             JOIN users u ON u.id = s.trainer_id
             LEFT JOIN trainer_profiles t ON t.user_id = s.trainer_id
             WHERE s.member_id = ? ORDER BY s.starts_at DESC", [$s['id']])]);

    /* Book a session.
       شخصان لا يجب أن يحجزا same Trainer in same Time, لذلك نقفل صف Trainer
       داخل معاملة (transaction) then نعيد فحص time ونحن ماسكون القفل. */
    case 'book':
        $s = need('Member');
        $v = required(['trainer_id', 'starts_at']);
        if (!valid_datetime($v['starts_at'])) fail('Choose a date and time.');

        $when = $v['starts_at'] . ':00';
        $ts   = strtotime($when);
        if ($ts === false || $ts < time())                         fail('This time has already passed.');
        if ($ts > strtotime('+60 days'))                           fail('Bookings are available up to 60 days in advance.');
        if ((int)date('i', $ts) % 30 !== 0)                        fail('Sessions start on the hour or half-hour.');
        if ((int)date('G', $ts) < 6 || (int)date('G', $ts) > 22)    fail('The gym is open from 6:00 AM to 10:00 PM.');

        $m = current_membership((int)$s['id']);
        if (!$m) fail('An active membership is required to book. Choose a plan first.');

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $trainer = one("SELECT id, name FROM users WHERE id = ? AND role = 'Trainer' AND active = 1 FOR UPDATE",
                           [(int)$v['trainer_id']]);
            if (!$trainer) { $pdo->rollBack(); fail('This trainer is unavailable.'); }

            $taken = one("SELECT id FROM sessions WHERE trainer_id = ? AND starts_at = ? AND status <> 'Cancelled'",
                         [$trainer['id'], $when]);
            if ($taken) { $pdo->rollBack(); fail($trainer['name'] . '  is already booked at this time. Choose another time.'); }

            $busy = one("SELECT id FROM sessions WHERE member_id = ? AND starts_at = ? AND status <> 'Cancelled'",
                        [$s['id'], $when]);
            if ($busy) { $pdo->rollBack(); fail('You already have another session at this time.'); }

            q("INSERT INTO sessions(member_id, trainer_id, starts_at, duration_min, status) VALUES(?,?,?,60,'Booked')",
              [$s['id'], $trainer['id'], $when]);
            $id = (int)$pdo->lastInsertId();
            $pdo->commit();
            out(['ok' => true, 'message' => 'Session booked with ' . $trainer['name'], 'id' => $id]);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }

    /* Member or Trainer يلغي Session Booked */
    case 'cancel':
        $s = need('Member', 'Trainer');
        $v = required(['id']);
        $row = one('SELECT * FROM sessions WHERE id = ?', [(int)$v['id']]);
        if (!$row) fail('Session not found.', 404);
        $owner = $s['role'] === 'Member' ? (int)$row['member_id'] : (int)$row['trainer_id'];
        if ($owner !== (int)$s['id']) fail('This session does not belong to you.', 403);
        if ($row['status'] !== 'Booked') fail('Only booked sessions can be cancelled.');
        q("UPDATE sessions SET status = 'Cancelled' WHERE id = ?", [$row['id']]);
        out(['ok' => true, 'message' => 'Session cancelled.']);

    /* Trainer: My Schedule */
    case 'schedule':
        $s = need('Trainer');
        out(['ok' => true,
             'upcoming' => all("SELECT s.*, u.name AS member_name, u.phone
                                FROM sessions s JOIN users u ON u.id = s.member_id
                                WHERE s.trainer_id = ? AND s.status = 'Booked' AND s.starts_at >= NOW()
                                ORDER BY s.starts_at", [$s['id']]),
             'past'     => all("SELECT s.*, u.name AS member_name
                                FROM sessions s JOIN users u ON u.id = s.member_id
                                WHERE s.trainer_id = ? AND (s.status <> 'Booked' OR s.starts_at < NOW())
                                ORDER BY s.starts_at DESC LIMIT 20", [$s['id']])]);

    /* Trainer يعلّم session كمكتملة ويكتب Note */
    case 'complete':
        $s = need('Trainer');
        $v = required(['id']);
        $row = one('SELECT * FROM sessions WHERE id = ? AND trainer_id = ?', [(int)$v['id'], $s['id']]);
        if (!$row) fail('Session not found.', 404);
        if ($row['status'] !== 'Booked') fail('This session is ' . ar($row['status']) . ' already.');
        q("UPDATE sessions SET status = 'Completed', notes = ? WHERE id = ?",
          [mb_substr(trim((string)inp('notes')), 0, 255), $row['id']]);
        out(['ok' => true, 'message' => 'Session marked as completed.']);

    default:
        fail('Unknown action.', 404);
}
