/* PulseGym — قائمة sessions Member with الفلترة والإلغاء */
let allSessions = [];
let filter = 'upcoming';

(async function load() {
  try {
    const res = await api('api/sessions.php?action=mine');
    allSessions = res.sessions;
    render();
  } catch (err) {
    toast(err.message, true);
    $('#sesBody').innerHTML = emptyRow(8, err.message);
  }
})();

function bucket(s) {
  const future = new Date(s.starts_at.replace(' ', 'T')) >= new Date();
  if (s.status === 'Booked' && future) return 'upcoming';
  if (s.status === 'Completed') return 'completed';
  if (s.status === 'Cancelled') return 'cancelled';
  return 'other';
}

function render() {
  const rows = allSessions.filter(s => filter === 'all' || bucket(s) === filter);
  $('#sesBody').innerHTML = rows.length ? rows.map(s => {
    const b = bucket(s);
    return `<tr class="${b === 'upcoming' ? '' : 'past'}">
      <td class="strong">${esc(s.trainer_name)}</td>
      <td class="muted small">${esc(s.specialty || '—')}</td>
      <td>${esc(formatDate(s.starts_at))}</td>
      <td class="nowrap">${esc(formatTime(s.starts_at))}</td>
      <td>${esc(s.duration_min)} min</td>
      <td>${statusBadge(s.status)}</td>
      <td class="muted small">${esc(s.notes || '—')}</td>
      <td class="right">${b === 'upcoming' ? `<button class="btn danger sm" data-cancel="${esc(s.id)}">Cancel</button>` : ''}</td>
    </tr>`;
  }).join('') : emptyRow(8, 'No sessions in this section');
}

$$('#tabs .tab').forEach(t => t.addEventListener('click', () => {
  $$('#tabs .tab').forEach(x => x.classList.remove('on'));
  t.classList.add('on');
  filter = t.dataset.filter;
  render();
}));

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-cancel]');
  if (!btn) return;
  if (!confirm('Cancel this session?')) return;
  btn.disabled = true;
  try {
    const res = await api('api/sessions.php', { action: 'cancel', id: btn.dataset.cancel });
    toast(res.message);
    const r = await api('api/sessions.php?action=mine');
    allSessions = r.sessions;
    render();
  } catch (err) {
    toast(err.message, true);
    btn.disabled = false;
  }
});
