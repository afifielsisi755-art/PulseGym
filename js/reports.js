/* PulseGym — report Manager: Revenue, sessions, Memberships حسب Plan */
const iso = (d) => d.toISOString().slice(0, 10);

function setRange(kind) {
  const now = new Date();
  let from, to;
  if (kind === 'month') {
    from = new Date(now.getFullYear(), now.getMonth(), 1);
    to = new Date(now.getFullYear(), now.getMonth() + 1, 0);
  } else if (kind === 'last') {
    from = new Date(now.getFullYear(), now.getMonth() - 1, 1);
    to = new Date(now.getFullYear(), now.getMonth(), 0);
  } else {
    from = new Date(now.getFullYear(), 0, 1);
    to = new Date(now.getFullYear(), 11, 31);
  }
  $('#from').value = iso(from);
  $('#to').value = iso(to);
}

async function load() {
  try {
    const rep = await api(`api/admin.php?action=report&from=${$('#from').value}&to=${$('#to').value}`);
    const t = rep.totals;

    $('#rRevenue').textContent = money(t.revenue);
    $('#rPayments').textContent = t.payments + ' paid · ' + t.failed + ' failed';
    $('#rSessions').textContent = t.sessions;
    $('#rCompleted').textContent = t.completed + ' Completed';
    $('#rNew').textContent = t.new_members;
    $('#rActive').textContent = t.active_members;

    $('#planRows').innerHTML = rep.by_plan.length ? rep.by_plan.map(p => `
      <tr><td class="strong">${esc(p.name)}</td><td>${esc(p.sold)}</td><td class="strong">${money(p.value)}</td></tr>`).join('')
      : emptyRow(3, 'No memberships in this period');

    $('#coachRows').innerHTML = rep.by_trainer.length ? rep.by_trainer.map(c => `
      <tr><td class="strong">${esc(c.name)}</td><td>${esc(c.total)}</td><td>${esc(c.done)}</td><td>${esc(c.cancelled)}</td></tr>`).join('')
      : emptyRow(4, 'No data available');

    const months = rep.by_month;
    const max = Math.max(1, ...months.map(m => Number(m.revenue)));
    $('#monthBars').innerHTML = months.length ? months.map(m => {
      const [y, mo] = m.month.split('-');
      return `<div class="bar-row">
        <div class="bar-top"><b>${EN_MONTHS[Number(mo) - 1]} ${esc(y)}</b><span>${money(m.revenue)}</span></div>
        <div class="bar-track"><span class="bar-fill" style="width:${Math.round(Number(m.revenue) / max * 100)}%"></span></div>
      </div>`;
    }).join('') : '<div class="empty">No payments yet</div>';
  } catch (err) {
    toast(err.message, true);
  }
}

setRange('month');
load();

$('#rangeForm').addEventListener('submit', (e) => { e.preventDefault(); load(); });
$$('[data-range]').forEach(b => b.addEventListener('click', () => { setRange(b.dataset.range); load(); }));
