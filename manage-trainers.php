<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Manager', 'Trainers', 'fa-user-tie');
?>
<div class="toolbar">
  <p class="muted small" style="margin:0">New trainers start with the password <code>123456</code> and can log in with their email.</p>
  <span class="sp"></span>
  <button class="btn" id="addTrainerBtn"><i class="fa-solid fa-plus"></i> New Trainer</button>
</div>

<div class="coach-grid" id="coachGrid"><div class="empty">Loading…</div></div>

<!-- Edit Trainer -->
<div class="modal" id="editModal" hidden>
  <div class="modal-bg" data-close></div>
  <div class="modal-card">
    <div class="card-h"><h2 id="editTitle">Edit Trainer</h2><span class="sp"></span>
      <button class="ib" type="button" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
    <form class="card-b" id="editForm">
      <input type="hidden" id="editId">
      <div class="field">
        <label for="editSpecialty">Specialty</label>
        <input id="editSpecialty" required placeholder="Example: Strength & Conditioning">
      </div>
      <div class="field">
        <label for="editFee">Session Price (EGP)</label>
        <input id="editFee" type="number" min="0" step="0.01" placeholder="150">
      </div>
      <div class="field">
        <label for="editBio">Bio</label>
        <textarea id="editBio"></textarea>
      </div>
      <label class="check"><input type="checkbox" id="editActive"> Trainer is available for booking</label>
      <p class="err" id="editErr" hidden></p>
      <div class="row" style="margin-top:.9rem">
        <button class="btn" type="submit" id="editBtn"><i class="fa-solid fa-check"></i> Save</button>
        <button class="btn ghost" type="button" data-close>Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- New Trainer -->
<div class="modal" id="addModal" hidden>
  <div class="modal-bg" data-close></div>
  <div class="modal-card">
    <div class="card-h"><h2>New Trainer</h2><span class="sp"></span>
      <button class="ib" type="button" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
    <form class="card-b" id="addForm">
      <div class="field"><label for="addName">Name</label><input id="addName" required></div>
      <div class="form-row">
        <div class="field"><label for="addEmail">Email Address</label><input id="addEmail" type="email" required dir="ltr" placeholder="coach@gym.com"></div>
        <div class="field"><label for="addPhone">Phone Number</label><input id="addPhone" required dir="ltr" placeholder="01012345678"></div>
      </div>
      <div class="form-row">
        <div class="field"><label for="addSpecialty">Specialty</label><input id="addSpecialty" required></div>
        <div class="field"><label for="addFee">Session Price (EGP)</label><input id="addFee" type="number" min="0" step="0.01" value="150"></div>
      </div>
      <div class="field"><label for="addBio">Bio</label><textarea id="addBio"></textarea></div>
      <p class="err" id="addErr" hidden></p>
      <div class="row">
        <button class="btn" type="submit" id="addBtn"><i class="fa-solid fa-user-plus"></i> Add</button>
        <button class="btn ghost" type="button" data-close>Cancel</button>
      </div>
    </form>
  </div>
</div>
<?php page_end(); ?>
