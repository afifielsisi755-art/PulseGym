<?php
require_once __DIR__ . '/bootstrap.php';
/* plans, شراء plan, واشتراك Member ومدفوعاته */

switch ($action) {
    /* عام: كروت Plans in Home */
    case 'plans':
        out(['ok' => true, 'plans' => all('SELECT * FROM plans WHERE active = 1 ORDER BY price')]);

    case 'mine':
        $s = need('Member');
        out([
            'ok'         => true,
            'membership' => current_membership((int)$s['id']),
            'payments'   => all('SELECT * FROM payments WHERE member_id = ? ORDER BY paid_at DESC, id DESC', [$s['id']]),
        ]);

    /* شراء or تجديد plan. payment simulated: البطاقة يمكن أن تُرفض عمداً للتجربة. */
    case 'subscribe':
        $s = need('Member');
        $v = required(['plan_id', 'method']);
        $plan = one('SELECT * FROM plans WHERE id = ? AND active = 1', [(int)$v['plan_id']]);
        if (!$plan) fail('This plan is unavailable.');
        if (!in_array($v['method'], ['Card', 'Cash', 'Wallet'], true)) fail('Unknown payment method.');

        $decline = inp('outcome') === 'decline';
        $pdo = db();
        $pdo->beginTransaction();
        try {
            /* نقفل صف Member as of لا يشتري اشتراكين بنقرتين متتاليتين */
            one('SELECT id FROM users WHERE id = ? FOR UPDATE', [$s['id']]);
            $invoice = next_invoice_no();

            if ($decline) {
                q("INSERT INTO payments(member_id, kind, reference_id, invoice_no, amount, method, status)
                   VALUES(?, 'Membership', 0, ?, ?, ?, 'Failed')",
                  [$s['id'], $invoice, $plan['price'], $v['method']]);
                $pdo->commit();
                fail("The bank declined the card (invoice {$invoice}). No amount was charged. Try another payment method.", 402);
            }

            $starts = date('Y-m-d');
            $ends   = date('Y-m-d', strtotime("+{$plan['duration_days']} days"));
            q("INSERT INTO memberships(member_id, plan_id, starts_on, ends_on, status) VALUES(?,?,?,?,'Active')",
              [$s['id'], $plan['id'], $starts, $ends]);
            $membershipId = (int)$pdo->lastInsertId();

            q("INSERT INTO payments(member_id, kind, reference_id, invoice_no, amount, method, status)
               VALUES(?, 'Membership', ?, ?, ?, ?, 'Paid')",
              [$s['id'], $membershipId, $invoice, $plan['price'], $v['method']]);
            $pdo->commit();
            out([
                'ok'      => true,
                'message' => "Plan activated: {$plan['name']} through " . fmt_date_short($ends),
                'invoice' => $invoice,
                'ends_on' => $ends,
            ]);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }

    default:
        fail('Unknown action.', 404);
}
