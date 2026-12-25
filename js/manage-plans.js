/* PulseGym — Add/Edit plan وإيقافها */
let plans = [];

(async function load() {
  try {
    const res = await api('api/admin.php?action=plans');
    plans = res.plans;
    render();
  } catch (err) {
    toast(err.message, true);
    $('#planBody').innerHTML = emptyRow(7, err.message);
  }
})();

function render() {
  $('#planBody').innerHTML = plans.length ? plans.map(p => `
    <tr>
      <td class="plan-name"><b>${esc(p.name)}</b><span>${esc(p.description)}</span></td>
      <td class="strong nowrap">${money(p.price)}</td>
      <td>${esc(p.duration_days)} days</td>
      <td>${esc(p.sessions_included)}</td>
      <td>${esc(p.sold)}</td>
      <td>${Number(p.active) ? '<span class="badge active"><span class="dot"></span>Active</span>' : '<span class="badge expired"><span class="dot"></span>Inactive</span>'}</td>
      <td class="right nowrap">
        <button class="btn ghost sm" data-edit="${esc(p.id)}">Edit</button>
        <button class="btn ${Number(p.active) ? 'danger' : 'ghost'} sm" data-toggle="${esc(p.id)}">${Number(p.active) ? 'Deactivate' : 'Activate'}</button>
      </td>
    </tr>`).join('') : emptyRow(7, 'No plans found');
}

function openModal(plan) {
  $('#planId').value = plan ? plan.id : '';
  $('#planModalTitle').textContent = plan ? 'Edit Plan' : 'New Plan';
  $('#planName').value = plan ? plan.name : '';
  $('#planPrice').value = plan ? plan.price : '';
  $('#planDays').value = plan ? plan.duration_days : '';
  $('#planSessions').value = plan ? plan.sessions_included : 0;
  $('#planDesc').value = plan ? plan.description : '';
  $('#planErr').hidden = true;
  $('#planModal').hidden = false;
}

$('#addPlanBtn').addEventListener('click', () => openModal(null));

document.addEventListener('click', async (e) => {
  const edit = e.target.closest('[data-edit]');
  if (edit) openModal(plans.find(p => String(p.id) === edit.dataset.edit));

  const tog = e.target.closest('[data-toggle]');
  if (tog) {
    tog.disabled = true;
    try {
      const res = await api('api/admin.php', { action: 'plan_toggle', id: tog.dataset.toggle });
      toast(res.message);
      const r = await api('api/admin.php?action=plans');
      plans = r.plans;
      render();
    } catch (err) { toast(err.message, true); tog.disabled = false; }
  }

  if (e.target.closest('[data-close]')) $('#planModal').hidden = true;
});

$('#planForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#planBtn');
  btn.disabled = true;
  try {
    const res = await api('api/admin.php', {
      action: 'plan_save',
      id: $('#planId').value,
      name: $('#planName').value.trim(),
      price: $('#planPrice').value,
      duration_days: $('#planDays').value,
      sessions_included: $('#planSessions').value,
      description: $('#planDesc').value.trim()
    });
    $('#planModal').hidden = true;
    toast(res.message);
    const r = await api('api/admin.php?action=plans');
    plans = r.plans;
    render();
  } catch (err) {
    $('#planErr').textContent = err.message;
    $('#planErr').hidden = false;
  }
  btn.disabled = false;
});
