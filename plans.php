<?php
require_once __DIR__ . '/includes/layout.php';
page_start('Member', 'Membership & Payments', 'fa-id-card');
?>
<section class="card" id="currentCard">
  <div class="card-b" id="currentBox"><div class="empty">Loading…</div></div>
</section>

<div class="section-head2">
  <h2>Available Plans</h2>
  <p class="muted small">Payments are simulated: choose card, cash, or wallet. The invoice appears in My Payments.</p>
</div>

<div class="plans" id="planList"><div class="empty">Loading…</div></div>

<!-- Payment window -->
<div class="modal" id="payModal" hidden>
  <div class="modal-bg" data-close></div>
  <div class="modal-card">
    <div class="card-h">
      <h2>Complete Payment</h2><span class="sp"></span>
      <button class="ib" type="button" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="payForm" class="card-b">
      <div class="pay-sum">
        <div><span class="muted small">Plan</span><b id="payPlanName">—</b></div>
        <div><span class="muted small">Duration</span><b id="payPlanDur">—</b></div>
        <div class="pay-total"><span class="muted small">Total</span><b id="payPlanPrice">—</b></div>
      </div>
      <input type="hidden" id="payPlanId" value="">

      <label class="field"><span>Payment Method</span></label>
      <div class="methods">
        <label class="method"><input type="radio" name="method" value="Card" checked><i class="fa-solid fa-credit-card"></i> Card</label>
        <label class="method"><input type="radio" name="method" value="Cash"><i class="fa-solid fa-money-bill-wave"></i> Cash</label>
        <label class="method"><input type="radio" name="method" value="Wallet"><i class="fa-solid fa-wallet"></i> Wallet</label>
      </div>

      <label class="check"><input type="checkbox" id="declineBox"> Simulate a card decline (to test a failed payment)</label>

      <p class="err" id="payErr" hidden></p>
      <div class="row" style="margin-top:.9rem">
        <button class="btn" type="submit" id="payBtn"><i class="fa-solid fa-lock"></i> Pay Now</button>
        <button class="btn ghost" type="button" data-close>Cancel</button>
      </div>
      <p class="tiny muted" style="margin-top:.6rem">Payment details are simulated and are not sent to any external service.</p>
    </form>
  </div>
</div>
<?php page_end(); ?>
