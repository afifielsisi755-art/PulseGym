/* PulseGym — جدول Trainer: Sessions Upcoming, Log in الإنجاز, والسجل */
let data = { upcoming: [], past: [] };

(async function load() {
  try {
    data = await api('api/sessions.php?action=schedule');
    render();
  } catch (err) {
    toast(err.message, true);
    $('#upcomingBox').innerHTML = `<div class="empty">${esc(err.message)}</div>`;
  }
})();

function render() {
  const today = new Date().toDateString();
  const todays = data.upcoming.filter(s => new Date(s.starts_at.replace(' ', 'T')).toDateString() === today);

  $('#statToday').textContent = todays.length;
  $('#statTodaySub').textContent = todays.length ? 'First session ' + formatTime(todays[0].starts_at) : 'No sessions today';
  $('#statUpcoming').textContent = data.upcoming.length;
  $('#statDone').textContent = data.past.filter(s => s.status === 'Completed').length;
  const members = new Set([...data.upcoming, ...data.past].map(s => s.member_name));
  $('#statMembers').textContent = members.size;
  $('#nextCount').textContent = data.upcoming.length + ' Sessions';

  $('#upcomingBox').innerHTML = data.upcoming.length ? data.upcoming.map(s => {
    const d = new Date(s.starts_at.replace(' ', 'T'));
    return `<div class="ses-card">
      <div class="ses-when"><b>${d.getDate()}</b><span>${EN_MONTHS[d.getMonth()]}</span></div>
      <div class="ses-main">
        <b>${esc(s.member_name)}</b>
        <span>${esc(formatTime(s.starts_at))} · ${esc(relativeTime(s.starts_at))}${s.phone ? ' · ' + esc(s.phone) : ''}</span>
      </div>
      <div class="ses-acts">
        <button class="btn sm" data-done="${esc(s.id)}" data-name="${esc(s.member_name)}" data-when="${esc(formatDate(s.starts_at) + ' · ' + formatTime(s.starts_at))}">Done</button>
        <button class="btn danger sm" data-cancel="${esc(s.id)}" title="Cancel"><i class="fa-solid fa-xmark"></i></button>
      </div>
    </div>`;
  }).join('') : '<div class="empty"><i class="fa-regular fa-calendar"></i>No upcoming sessions</div>';

  $('#pastBody').innerHTML = data.past.length ? data.past.slice(0, 12).map(s => `
    <tr>
      <td class="strong">${esc(s.member_name)}</td>
      <td class="nowrap">${esc(formatDate(s.starts_at))}</td>
      <td>${statusBadge(s.status)}</td>
      <td class="muted small">${esc(s.notes || '—')}</td>
    </tr>`).join('') : emptyRow(4, 'No history yet');
}

/* فتح نافذة الإنجاز */
document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-done]');
  if (btn) {
    $('#doneId').value = btn.dataset.done;
    $('#doneWho').textContent = btn.dataset.name + ' — ' + btn.dataset.when;
    $('#doneNotes').value = '';
    $('#doneErr').hidden = true;
    $('#doneModal').hidden = false;
  }
  if (e.target.closest('[data-close]')) $('#doneModal').hidden = true;

  const cancel = e.target.closest('[data-cancel]');
  if (cancel) cancelSession(cancel.dataset.cancel);
});

async function cancelSession(id) {
  if (!confirm('Cancel this session?')) return;
  try {
    const res = await api('api/sessions.php', { action: 'cancel', id });
    toast(res.message);
    data = await api('api/sessions.php?action=schedule');
    render();
  } catch (err) { toast(err.message, true); }
}

$('#doneForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#doneBtn');
  btn.disabled = true;
  try {
    const res = await api('api/sessions.php', {
      action: 'complete',
      id: $('#doneId').value,
      notes: $('#doneNotes').value.trim()
    });
    $('#doneModal').hidden = true;
    toast(res.message);
    data = await api('api/sessions.php?action=schedule');
    render();
  } catch (err) {
    $('#doneErr').textContent = err.message;
    $('#doneErr').hidden = false;
  }
  btn.disabled = false;
});
