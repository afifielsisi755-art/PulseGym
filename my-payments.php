<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Member', 'My Payments', 'fa-receipt');
?>
<div class="stats pay-stats">
  <div class="stat dark">
    <div class="k">Total Paid</div>
    <div class="v" id="sumPaid">—</div>
    <div class="sub" id="sumCount">—</div>
  </div>
  <div class="stat">
    <div class="k">Memberships</div>
    <div class="v" id="sumMembership">—</div>
    <div class="sub">Membership total</div>
  </div>
  <div class="stat">
    <div class="k">Trainer Sessions</div>
    <div class="v" id="sumSessions">—</div>
    <div class="sub">Session total</div>
  </div>
  <div class="stat">
    <div class="k">Failed Payments</div>
    <div class="v" id="sumFailed">—</div>
    <div class="sub">No money was charged</div>
  </div>
</div>

<section class="card">
  <div class="card-h"><h2>Invoices</h2><span class="sp"></span><span class="badge info">Simulated Payment</span></div>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr><th>Invoice Number</th><th>Type</th><th>Amount</th><th>Payment Method</th><th>Status</th><th>Date</th></tr>
      </thead>
      <tbody id="payBody"><tr><td colspan="6"><div class="empty">Loading…</div></td></tr></tbody>
    </table>
  </div>
  <div class="card-foot small muted"><i class="fa-solid fa-circle-info"></i> These are demo invoices. No real payment is processed.</div>
</section>
<?php page_end(); ?>
