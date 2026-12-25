/* PulseGym — قائمة Members وحالة اشتراكهم */
let members = [];

(async function load() {
  try {
    const res = await api('api/admin.php?action=members');
    members = res.members;
    render();
  } catch (err) {
    toast(err.message, true);
    $('#memBody').innerHTML = emptyRow(9, err.message);
  }
})();

function render() {
  const active = members.filter(m => m.plan_name).length;
  $('#memSum').textContent = members.length + ' members · ' + active + ' active memberships';

  $('#memBody').innerHTML = members.length ? members.map(m => `
    <tr>
      <td class="mem-name"><b>${esc(m.name)}</b><span>Joined ${esc(formatDateShort(m.created_at))}</span></td>
      <td class="contact">${esc(m.email)}<br><span class="muted">${esc(m.phone || '—')}</span></td>
      <td>${m.plan_name ? esc(m.plan_name) : '<span class="badge expired"><span class="dot"></span>None</span>'}</td>
      <td class="nowrap">${m.ends_on ? esc(formatDateShort(m.ends_on)) : '—'}</td>
      <td>${esc(m.upcoming)}</td>
      <td>${esc(m.done)}</td>
      <td class="strong nowrap">${money(m.spent)}</td>
      <td>${Number(m.active) ? '<span class="badge active"><span class="dot"></span>Active</span>' : '<span class="badge failed"><span class="dot"></span>Inactive</span>'}</td>
      <td class="right"><button class="btn ${Number(m.active) ? 'danger' : 'ghost'} sm" data-toggle="${esc(m.id)}">${Number(m.active) ? 'Deactivate' : 'Activate'}</button></td>
    </tr>`).join('') : emptyRow(9, 'No members found');
}

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-toggle]');
  if (!btn) return;
  btn.disabled = true;
  try {
    const res = await api('api/admin.php', { action: 'member_toggle', id: btn.dataset.toggle });
    toast(res.message);
    const r = await api('api/admin.php?action=members');
    members = r.members;
    render();
  } catch (err) { toast(err.message, true); btn.disabled = false; }
});
