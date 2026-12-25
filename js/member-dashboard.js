/* PulseGym — Member Dashboard: أرقام Membership + Next Session + recent Sessions */
(async function () {
  try {
    const [mem, ses] = await Promise.all([
      api('api/membership.php?action=mine'),
      api('api/sessions.php?action=mine')
    ]);

    /* ---------- Membership ---------- */
    const m = mem.membership;
    if (m) {
      $('#statPlan').textContent = m.plan_name;
      $('#statPlanSub').textContent = 'Ends ' + formatDateShort(m.ends_on);
      const days = Math.max(0, Math.ceil((new Date(m.ends_on + 'T23:59:59') - new Date()) / 86400000));
      $('#statDays').textContent = days;
      $('#statDaysSub').textContent = days <= 7 ? 'Ending soon — renew' : 'Active membership';
    } else {
      $('#statPlan').textContent = 'No membership';
      $('#statPlanSub').innerHTML = '<a href="plans.php" style="color:var(--lime)">Choose a plan</a>';
      $('#statDays').textContent = '0';
      $('#statDaysSub').textContent = 'Membership required';
    }

    /* ---------- numbers ---------- */
    const now = new Date();
    const upcoming = ses.sessions.filter(s => s.status === 'Booked' && new Date(s.starts_at.replace(' ', 'T')) >= now);
    const paid = mem.payments.filter(p => p.status === 'Paid').reduce((a, p) => a + Number(p.amount), 0);
    $('#statUpcoming').textContent = upcoming.length;
    $('#statPaid').textContent = money(paid);
    $('#statPaidSub').textContent = mem.payments.filter(p => p.status === 'Paid').length + ' paid invoices';

    /* ---------- Next Session ---------- */
    const box = $('#nextSession');
    if (upcoming.length) {
      const n = upcoming.sort((a, b) => a.starts_at.localeCompare(b.starts_at))[0];
      const d = new Date(n.starts_at.replace(' ', 'T'));
      box.innerHTML = `
        <div class="next-card">
          <div class="next-when"><b>${d.getDate()}</b><span>${EN_MONTHS[d.getMonth()]}</span></div>
          <div class="next-info">
            <h3>${esc(n.trainer_name)}</h3>
            <p>${esc(n.specialty || '')} · ${esc(formatTime(n.starts_at))} · ${esc(n.duration_min)} minutes</p>
            <p class="small">${esc(relativeTime(n.starts_at))}</p>
          </div>
          <span class="sp"></span>
          ${statusBadge('Booked')}
        </div>`;
    } else {
      box.innerHTML = `<div class="empty"><i class="fa-regular fa-calendar"></i>No session booked — <a href="book-session.php" style="color:var(--lime-2)">Book one</a></div>`;
    }

    /* ---------- recent Sessions ---------- */
    const rows = ses.sessions.slice(0, 5);
    $('#recentBody').innerHTML = rows.length ? rows.map(s => `
      <tr>
        <td>${esc(s.trainer_name)}</td>
        <td>${esc(formatDate(s.starts_at))}</td>
        <td>${esc(formatTime(s.starts_at))}</td>
        <td>${statusBadge(s.status)}</td>
        <td class="muted small">${esc(s.notes || '—')}</td>
      </tr>`).join('') : emptyRow(5, 'No sessions yet');
  } catch (err) {
    toast(err.message, true);
  }
})();
