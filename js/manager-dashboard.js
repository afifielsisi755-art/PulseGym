/* PulseGym — Dashboard Manager: أرقام month + Trainer Sessions + Recent Members */
(async function load() {
  try {
    const [rep, mem] = await Promise.all([
      api('api/admin.php?action=report'),
      api('api/admin.php?action=members')
    ]);
    const t = rep.totals;

    $('#mRevenue').textContent = money(t.revenue);
    $('#mRevenueSub').textContent = t.payments + ' paid · ' + t.failed + ' failed';
    $('#mActive').textContent = t.active_members;
    $('#mSessions').textContent = t.sessions;
    $('#mSessionsSub').textContent = t.completed + ' Completed Sessions';
    $('#mNew').textContent = t.new_members;

    /* أعمدة Trainer Sessions */
    const rows = rep.by_trainer;
    const max = Math.max(1, ...rows.map(r => Number(r.total)));
    $('#coachBars').innerHTML = rows.length ? rows.map(r => `
      <div class="bar-row">
        <div class="bar-top"><b>${esc(r.name)}</b><span>${esc(r.total)} Session · ${esc(r.done)} Completed</span></div>
        <div class="bar-track"><span class="bar-fill" style="width:${Math.round(Number(r.total) / max * 100)}%"></span></div>
      </div>`).join('') : '<div class="empty">No data available</div>';

    /* Recent Members */
    const list = mem.members.slice(0, 6);
    $('#memberBody').innerHTML = list.length ? list.map(m => `
      <tr>
        <td class="strong">${esc(m.name)}</td>
        <td>${m.plan_name ? esc(m.plan_name) : '<span class="badge expired"><span class="dot"></span>No membership</span>'}</td>
        <td>${esc(m.upcoming)}</td>
      </tr>`).join('') : emptyRow(3, 'No members found');
  } catch (err) {
    toast(err.message, true);
  }
})();
