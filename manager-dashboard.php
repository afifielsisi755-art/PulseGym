<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Manager', 'Dashboard', 'fa-house');
?>
<div class="stats">
  <div class="stat dark">
    <div class="k">Monthly Revenue</div>
    <div class="v" id="mRevenue">—</div>
    <div class="sub" id="mRevenueSub">—</div>
  </div>
  <div class="stat">
    <div class="k">Active Members</div>
    <div class="v" id="mActive">—</div>
    <div class="sub">With an active membership</div>
  </div>
  <div class="stat">
    <div class="k">Sessions this month</div>
    <div class="v" id="mSessions">—</div>
    <div class="sub" id="mSessionsSub">—</div>
  </div>
  <div class="stat">
    <div class="k">New Memberships</div>
    <div class="v" id="mNew">—</div>
    <div class="sub">This month</div>
  </div>
</div>

<div class="m-grid">
  <section class="card">
    <div class="card-h"><h2>Trainer Sessions This Month</h2><span class="sp"></span><a class="btn ghost sm" href="reports.php">Full Report</a></div>
    <div class="card-b" id="coachBars"><div class="empty">Loading…</div></div>
  </section>

  <section class="card">
    <div class="card-h"><h2>Recent Members</h2><span class="sp"></span><a class="btn ghost sm" href="manage-members.php">All</a></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Member</th><th>Plan</th><th>Upcoming sessions</th></tr></thead>
        <tbody id="memberBody"><tr><td colspan="3"><div class="empty">Loading…</div></td></tr></tbody>
      </table>
    </div>
  </section>
</div>

<div class="m-links">
  <a class="mlink" href="manage-plans.php"><i class="fa-solid fa-tags"></i><b>Plans</b><span>Add plans and update prices</span></a>
  <a class="mlink" href="manage-members.php"><i class="fa-solid fa-users"></i><b>Members</b><span>Memberships and status</span></a>
  <a class="mlink" href="manage-trainers.php"><i class="fa-solid fa-user-tie"></i><b>Trainers</b><span>Team and specialties</span></a>
  <a class="mlink" href="reports.php"><i class="fa-solid fa-chart-simple"></i><b>Reports</b><span>Revenue and sessions</span></a>
</div>
<?php page_end(); ?>
