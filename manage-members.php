<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Manager', 'Members', 'fa-users');
?>
<div class="toolbar">
  <div class="sum" id="memSum">—</div>
</div>

<section class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr><th>Member</th><th>Contact</th><th>Plan</th><th>Ends in</th><th>Upcoming sessions</th><th>Completed sessions</th><th>Total Paid</th><th>Status</th><th></th></tr>
      </thead>
      <tbody id="memBody"><tr><td colspan="9"><div class="empty">Loading…</div></td></tr></tbody>
    </table>
  </div>
</section>
<?php page_end(); ?>
