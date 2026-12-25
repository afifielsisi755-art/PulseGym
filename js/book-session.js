/* PulseGym — Book a session: Trainer + Date + وقت, والتحقق النهائي in السيرفر */
let trainers = [];

/* خيارات Time: from 6:00 لـ 21:30 all نص ساعة */
(function fillTimes() {
  const sel = $('#time');
  for (let h = 6; h <= 21; h++) {
    for (const m of ['00', '30']) {
      const v = String(h).padStart(2, '0') + ':' + m;
      const label = (h % 12 || 12) + ':' + m + ' ' + (h < 12 ? 'AM' : 'PM');
      sel.insertAdjacentHTML('beforeend', `<option value="${v}">${label}</option>`);
    }
  }
  const d = new Date();
  d.setDate(d.getDate() + 1);
  $('#date').value = d.toISOString().slice(0, 10);
  $('#date').min = new Date().toISOString().slice(0, 10);
  const max = new Date(); max.setDate(max.getDate() + 60);
  $('#date').max = max.toISOString().slice(0, 10);
})();

(async function load() {
  try {
    const [t, s] = await Promise.all([
      api('api/sessions.php?action=trainers'),
      api('api/sessions.php?action=mine')
    ]);
    trainers = t.trainers;
    $('#trainerList').innerHTML = trainers.length ? trainers.map((x, i) => `
      <label class="tr-card${i === 0 ? ' on' : ''}">
        <input type="radio" name="trainer" value="${esc(x.id)}" ${i === 0 ? 'checked' : ''}>
        <span class="tr-av">${esc(x.name.trim().charAt(0))}</span>
        <span class="tr-info"><b>${esc(x.name)}</b><span>${esc(x.specialty)}</span></span>
        <span class="tr-fee">${money(x.session_fee)} / Session</span>
      </label>`).join('') : '<div class="empty">No trainers available</div>';

    $$('.tr-card input').forEach(inp => inp.addEventListener('change', () => {
      $$('.tr-card').forEach(c => c.classList.remove('on'));
      inp.closest('.tr-card').classList.add('on');
    }));

    renderUpcoming(s.sessions);
  } catch (err) {
    toast(err.message, true);
  }
})();

function renderUpcoming(sessions) {
  const now = new Date();
  const list = sessions
    .filter(s => s.status === 'Booked' && new Date(s.starts_at.replace(' ', 'T')) >= now)
    .sort((a, b) => a.starts_at.localeCompare(b.starts_at));
  $('#upcomingList').innerHTML = list.length ? list.map(s => {
    const d = new Date(s.starts_at.replace(' ', 'T'));
    return `<div class="up-item">
      <div class="up-when"><b>${d.getDate()}</b><span>${EN_MONTHS[d.getMonth()]}</span></div>
      <div class="up-info"><b>${esc(s.trainer_name)}</b><span>${esc(formatTime(s.starts_at))} · ${esc(relativeTime(s.starts_at))}</span></div>
    </div>`;
  }).join('') : '<div class="empty"><i class="fa-regular fa-calendar"></i>No upcoming sessions</div>';
}

$('#bookForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#bookBtn');
  const err = $('#bookErr');
  err.hidden = true;
  const picked = document.querySelector('input[name="trainer"]:checked');
  if (!picked) { toast('Choose a trainer first.', true); return; }
  btn.disabled = true;
  try {
    const res = await api('api/sessions.php', {
      action: 'book',
      trainer_id: picked.value,
      starts_at: $('#date').value + ' ' + $('#time').value
    });
    toast(res.message);
    setTimeout(() => window.location.href = 'my-sessions.php', 900);
  } catch (e2) {
    err.textContent = e2.message;
    err.hidden = false;
    btn.disabled = false;
  }
});
