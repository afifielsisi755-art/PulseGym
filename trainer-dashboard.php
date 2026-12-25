<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Trainer', 'My Schedule', 'fa-calendar-days');
?>
<div class="stats">
  <div class="stat dark">
    <div class="k">Today’s sessions</div>
    <div class="v" id="statToday">—</div>
    <div class="sub" id="statTodaySub">—</div>
  </div>
  <div class="stat">
    <div class="k">Upcoming sessions</div>
    <div class="v" id="statUpcoming">—</div>
    <div class="sub">Booked by members</div>
  </div>
  <div class="stat">
    <div class="k">Completed sessions</div>
    <div class="v" id="statDone">—</div>
    <div class="sub">Logged in history</div>
  </div>
  <div class="stat">
    <div class="k">Different members</div>
    <div class="v" id="statMembers">—</div>
    <div class="sub">Trained</div>
  </div>
</div>

<div class="tr-grid">
  <section class="card">
    <div class="card-h"><h2>Upcoming sessions</h2><span class="sp"></span><span class="badge info" id="nextCount">—</span></div>
    <div class="card-b" id="upcomingBox"><div class="empty">Loading…</div></div>
  </section>

  <section class="card">
    <div class="card-h"><h2>History</h2></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Member</th><th>Date</th><th>Status</th><th>Note</th></tr></thead>
        <tbody id="pastBody"><tr><td colspan="4"><div class="empty">Loading…</div></td></tr></tbody>
      </table>
    </div>
  </section>
</div>

<!-- إكمال Session -->
<div class="modal" id="doneModal" hidden>
  <div class="modal-bg" data-close></div>
  <div class="modal-card">
    <div class="card-h"><h2>Mark session as completed</h2><span class="sp"></span>
      <button class="ib" type="button" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
    <form class="card-b" id="doneForm">
      <p class="small muted" id="doneWho">—</p>
      <input type="hidden" id="doneId">
      <div class="field">
        <label for="doneNotes">Notes for the member (optional)</label>
        <textarea id="doneNotes" placeholder="Example: Focused on squats, using 60 kg."></textarea>
      </div>
      <p class="err" id="doneErr" hidden></p>
      <div class="row">
        <button class="btn" type="submit" id="doneBtn"><i class="fa-solid fa-check"></i> Confirm completion</button>
        <button class="btn ghost" type="button" data-close>Cancel</button>
      </div>
    </form>
  </div>
</div>
<?php page_end(); ?>
