<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Manager', 'Reports', 'fa-chart-simple');
?>
<form class="range" id="rangeForm">
  <div class="field">
    <label for="from">From</label>
    <input type="date" id="from" required>
  </div>
  <div class="field">
    <label for="to">To</label>
    <input type="date" id="to" required>
  </div>
  <button class="btn" type="submit"><i class="fa-solid fa-rotate"></i> Refresh</button>
  <span class="sp"></span>
  <div class="range-quick">
    <button type="button" class="btn ghost sm" data-range="month">This Month</button>
    <button type="button" class="btn ghost sm" data-range="last">Last Month</button>
    <button type="button" class="btn ghost sm" data-range="year">This Year</button>
  </div>
</form>

<div class="stats">
  <div class="stat dark">
    <div class="k">Revenue</div>
    <div class="v" id="rRevenue">—</div>
    <div class="sub" id="rPayments">—</div>
  </div>
  <div class="stat">
    <div class="k">Sessions</div>
    <div class="v" id="rSessions">—</div>
    <div class="sub" id="rCompleted">—</div>
  </div>
  <div class="stat">
    <div class="k">New Memberships</div>
    <div class="v" id="rNew">—</div>
    <div class="sub">For this period</div>
  </div>
  <div class="stat">
    <div class="k">Active Members</div>
    <div class="v" id="rActive">—</div>
    <div class="sub">As of today</div>
  </div>
</div>

<div class="rep-grid">
  <section class="card">
    <div class="card-h"><h2>Memberships by Plan</h2></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Plan</th><th>Memberships</th><th>Value</th></tr></thead>
        <tbody id="planRows"><tr><td colspan="3"><div class="empty">Loading…</div></td></tr></tbody>
      </table>
    </div>
  </section>

  <section class="card">
    <div class="card-h"><h2>Trainer Sessions</h2></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Trainer</th><th>Total</th><th>Completed</th><th>Cancelled</th></tr></thead>
        <tbody id="coachRows"><tr><td colspan="4"><div class="empty">Loading…</div></td></tr></tbody>
      </table>
    </div>
  </section>
</div>

<section class="card mt">
  <div class="card-h"><h2>Revenue Over the Last 6 Months</h2></div>
  <div class="card-b" id="monthBars"><div class="empty">Loading…</div></div>
</section>
<?php page_end(); ?>
