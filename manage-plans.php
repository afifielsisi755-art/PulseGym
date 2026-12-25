<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Manager', 'Manage Plans', 'fa-tags');
?>
<div class="toolbar">
  <p class="muted small" style="margin:0">Only active plans are shown publicly. Deactivating a plan does not delete existing memberships.</p>
  <span class="sp"></span>
  <button class="btn" id="addPlanBtn"><i class="fa-solid fa-plus"></i> New Plan</button>
</div>

<section class="card">
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Plan</th><th>Price</th><th>Duration</th><th>Trainer Sessions</th><th>Sales</th><th>Status</th><th></th></tr></thead>
      <tbody id="planBody"><tr><td colspan="7"><div class="empty">Loading…</div></td></tr></tbody>
    </table>
  </div>
</section>

<div class="modal" id="planModal" hidden>
  <div class="modal-bg" data-close></div>
  <div class="modal-card">
    <div class="card-h"><h2 id="planModalTitle">New Plan</h2><span class="sp"></span>
      <button class="ib" type="button" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
    <form class="card-b" id="planForm">
      <input type="hidden" id="planId">
      <div class="field">
        <label for="planName">Plan Name</label>
        <input id="planName" required placeholder="Example: Starter">
      </div>
      <div class="form-row">
        <div class="field">
          <label for="planPrice">Price (EGP)</label>
          <input id="planPrice" type="number" min="0" step="0.01" required placeholder="350">
        </div>
        <div class="field">
          <label for="planDays">Duration (days)</label>
          <input id="planDays" type="number" min="1" max="730" required placeholder="30">
        </div>
      </div>
      <div class="field">
        <label for="planSessions">Included trainer sessions</label>
        <input id="planSessions" type="number" min="0" value="0">
      </div>
      <div class="field">
        <label for="planDesc">Short Description</label>
        <textarea id="planDesc" placeholder="A short description shown on the plan card."></textarea>
      </div>
      <p class="err" id="planErr" hidden></p>
      <div class="row">
        <button class="btn" type="submit" id="planBtn"><i class="fa-solid fa-check"></i> Save</button>
        <button class="btn ghost" type="button" data-close>Cancel</button>
      </div>
    </form>
  </div>
</div>
<?php page_end(); ?>
