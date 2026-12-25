/* PulseGym — اختيار plan ودفع simulated */
let plans = [];

(async function load() {
  try {
    const [p, m] = await Promise.all([
      api('api/membership.php?action=plans'),
      api('api/membership.php?action=mine')
    ]);
    plans = p.plans;
    renderCurrent(m.membership);
    renderPlans();
  } catch (err) {
    toast(err.message, true);
    $('#planList').innerHTML = `<div class="empty">${esc(err.message)}</div>`;
  }
})();

function renderCurrent(m) {
  const box = $('#currentBox');
  if (!m) {
    box.innerHTML = `
      <div class="cur-ico"><i class="fa-solid fa-circle-exclamation"></i></div>
      <div class="cur-main"><h3>No active membership</h3><p>Choose a plan below to activate your membership and book sessions.</p></div>`;
    return;
  }
  const days = Math.max(0, Math.ceil((new Date(m.ends_on + 'T23:59:59') - new Date()) / 86400000));
  box.innerHTML = `
    <div class="cur-ico"><i class="fa-solid fa-id-card"></i></div>
    <div class="cur-main">
      <h3>${esc(m.plan_name)} ${statusBadge('Active')}</h3>
      <p>Started ${esc(formatDateShort(m.starts_on))} · Ends ${esc(formatDateShort(m.ends_on))} · ${esc(m.sessions_included)} trainer sessions included</p>
    </div>
    <div class="cur-days"><b>${days}</b><span>days remaining</span></div>`;
}

function renderPlans() {
  $('#planList').innerHTML = plans.map((p, i) => `
    <article class="plan${i === 1 ? ' best' : ''}">
      ${i === 1 ? '<span class="plan-tag">Most Popular</span>' : ''}
      <h3>${esc(p.name)}</h3>
      <div class="plan-price">${money(p.price)}</div>
      <div class="plan-dur">For ${esc(p.duration_days)} days · ${esc(p.sessions_included)} trainer sessions</div>
      <p class="plan-desc">${esc(p.description)}</p>
      <button class="btn block${i === 1 ? '' : ' ghost'}" data-buy="${esc(p.id)}">Join or Renew</button>
    </article>`).join('');
}

/* فتح Payment window */
document.addEventListener('click', (e) => {
  const buy = e.target.closest('[data-buy]');
  if (buy) {
    const p = plans.find(x => String(x.id) === buy.dataset.buy);
    if (!p) return;
    $('#payPlanId').value = p.id;
    $('#payPlanName').textContent = p.name;
    $('#payPlanDur').textContent = p.duration_days + ' days';
    $('#payPlanPrice').textContent = money(p.price);
    $('#payErr').hidden = true;
    $('#declineBox').checked = false;
    $('#payModal').hidden = false;
  }
  if (e.target.closest('[data-close]')) $('#payModal').hidden = true;
});

/* تنفيذ payment */
$('#payForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#payBtn');
  const err = $('#payErr');
  btn.disabled = true;
  err.hidden = true;
  const method = document.querySelector('input[name="method"]:checked').value;
  try {
    const res = await api('api/membership.php', {
      action: 'subscribe',
      plan_id: $('#payPlanId').value,
      method,
      outcome: $('#declineBox').checked ? 'decline' : 'ok'
    });
    $('#payModal').hidden = true;
    toast(res.message + ' · invoice ' + res.invoice);
    setTimeout(() => window.location.reload(), 1200);
  } catch (e2) {
    err.textContent = e2.message;
    err.hidden = false;
    btn.disabled = false;
  }
});
