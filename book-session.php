<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Member', 'Book a Training Session', 'fa-calendar-plus');
?>
<div class="book-grid">
  <section class="card">
    <div class="card-h"><h2>1. Choose a Trainer</h2></div>
    <div class="card-b">
      <div class="trainers" id="trainerList"><div class="empty">Loading…</div></div>
    </div>
  </section>

  <section class="card">
    <div class="card-h"><h2>2. Choose a Time</h2></div>
    <form class="card-b" id="bookForm">
      <div class="form-row">
        <div class="field">
          <label for="date">Date</label>
          <input type="date" id="date" required>
        </div>
        <div class="field">
          <label for="time">Time</label>
          <select id="time" required></select>
        </div>
      </div>
      <p class="hint small muted">The gym is open from 6:00 AM to 10:00 PM. Sessions start on the hour or half-hour.</p>
      <p class="err" id="bookErr" hidden></p>
      <button class="btn block" type="submit" id="bookBtn"><i class="fa-solid fa-check"></i> Book Session</button>
    </form>
  </section>

  <aside class="card">
    <div class="card-h"><h2>Your Upcoming Sessions</h2><span class="sp"></span><a class="btn ghost sm" href="my-sessions.php">All</a></div>
    <div class="card-b" id="upcomingList"><div class="empty">Loading…</div></div>
  </aside>
</div>
<?php page_end(); ?>
