<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Member', 'Hello, {n}', 'fa-house');
?>
<div class="stats">
  <div class="stat dark">
    <div class="k">Current Membership</div>
    <div class="v" id="statPlan">—</div>
    <div class="sub" id="statPlanSub">Loading…</div>
  </div>
  <div class="stat">
    <div class="k">Days Remaining</div>
    <div class="v" id="statDays">—</div>
    <div class="sub" id="statDaysSub">Membership status</div>
  </div>
  <div class="stat">
    <div class="k">Upcoming sessions</div>
    <div class="v" id="statUpcoming">—</div>
    <div class="sub">Booked with trainers</div>
  </div>
  <div class="stat">
    <div class="k">Total Paid</div>
    <div class="v" id="statPaid">—</div>
    <div class="sub" id="statPaidSub">Successful invoices</div>
  </div>
</div>

<div class="dash-grid">
  <section class="card">
    <div class="card-h"><h2>Next Session</h2><span class="sp"></span><a class="btn ghost sm" href="book-session.php"><i class="fa-solid fa-plus"></i> New Session</a></div>
    <div class="card-b" id="nextSession">
      <div class="empty"><i class="fa-regular fa-clock"></i>Loading…</div>
    </div>
  </section>

  <section class="card">
    <div class="card-h"><h2>Quick Links</h2></div>
    <div class="card-b quick">
      <a href="book-session.php"><i class="fa-solid fa-calendar-plus"></i><span>Book a session</span><small>with any available trainer</small></a>
      <a href="plans.php"><i class="fa-solid fa-id-card"></i><span>Membership & Payments</span><small>Choose a plan or renew</small></a>
      <a href="my-payments.php"><i class="fa-solid fa-receipt"></i><span>My Payments</span><small>All invoices</small></a>
    </div>
  </section>
</div>

<section class="card mt">
  <div class="card-h"><h2>Recent Sessions</h2><span class="sp"></span><a class="btn ghost sm" href="my-sessions.php">All sessions</a></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Trainer</th><th>Date</th><th>Time</th><th>Status</th><th>Trainer notes</th></tr></thead>
      <tbody id="recentBody"><tr><td colspan="5"><div class="empty">Loading…</div></td></tr></tbody>
    </table>
  </div>
</section>
<?php page_end(); ?>
