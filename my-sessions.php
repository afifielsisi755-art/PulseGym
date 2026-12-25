<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Member', 'My Sessions', 'fa-dumbbell');
?>
<div class="toolbar">
  <div class="tabs" id="tabs">
    <button class="tab on" data-filter="upcoming">Upcoming</button>
    <button class="tab" data-filter="completed">Completed</button>
    <button class="tab" data-filter="cancelled">Cancelled</button>
    <button class="tab" data-filter="all">All</button>
  </div>
  <span class="sp"></span>
  <a class="btn" href="book-session.php"><i class="fa-solid fa-plus"></i> New Session</a>
</div>

<section class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr><th>Trainer</th><th>Specialty</th><th>Date</th><th>Time</th><th>Duration</th><th>Status</th><th>Notes</th><th></th></tr>
      </thead>
      <tbody id="sesBody"><tr><td colspan="8"><div class="empty">Loading…</div></td></tr></tbody>
    </table>
  </div>
</section>
<?php page_end(); ?>
