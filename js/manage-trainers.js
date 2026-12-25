/* PulseGym — إدارة فريق Trainers */
let coaches = [];

(async function load() {
  await refresh();
})();

async function refresh() {
  try {
    const res = await api('api/admin.php?action=trainers');
    coaches = res.trainers;
    render();
  } catch (err) {
    toast(err.message, true);
    $('#coachGrid').innerHTML = `<div class="empty">${esc(err.message)}</div>`;
  }
}

function render() {
  $('#coachGrid').innerHTML = coaches.length ? coaches.map(c => `
    <article class="coach-card">
      <div class="coach-head">
        <div class="coach-av">${esc(c.name.trim().charAt(0))}</div>
        <div>
          <b>${esc(c.name)}</b>
          <span>${esc(c.email)}</span>
        </div>
        <span class="sp"></span>
        ${Number(c.active) ? '<span class="badge active"><span class="dot"></span>Available</span>' : '<span class="badge expired"><span class="dot"></span>Inactive</span>'}
      </div>
      <div class="coach-spec">${esc(c.specialty || 'No specialty')}</div>
      <p class="coach-bio">${esc(c.bio || '')}</p>
      <div class="coach-nums">
        <div><b>${esc(c.upcoming)}</b> Upcoming sessions</div>
        <div><b>${esc(c.done)}</b> Completed</div>
        <div><b>${money(c.session_fee || 0)}</b> per session</div></div>
      </div>
      <button class="btn ghost sm" data-edit="${esc(c.id)}"><i class="fa-solid fa-pen"></i> Edit</button>
    </article>`).join('') : '<div class="empty">No trainers found</div>';
}

document.addEventListener('click', (e) => {
  const ed = e.target.closest('[data-edit]');
  if (ed) {
    const c = coaches.find(x => String(x.id) === ed.dataset.edit);
    if (!c) return;
    $('#editId').value = c.id;
    $('#editTitle').textContent = 'Edit ' + c.name;
    $('#editSpecialty').value = c.specialty || '';
    $('#editFee').value = c.session_fee || 0;
    $('#editBio').value = c.bio || '';
    $('#editActive').checked = Number(c.active) === 1;
    $('#editErr').hidden = true;
    $('#editModal').hidden = false;
  }
  if (e.target.closest('[data-close]')) {
    $('#editModal').hidden = true;
    $('#addModal').hidden = true;
  }
});

$('#addTrainerBtn').addEventListener('click', () => {
  ['#addName', '#addEmail', '#addPhone', '#addSpecialty', '#addBio'].forEach(s => $(s).value = '');
  $('#addErr').hidden = true;
  $('#addModal').hidden = false;
});

$('#editForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#editBtn');
  btn.disabled = true;
  try {
    const res = await api('api/admin.php', {
      action: 'trainer_update',
      id: $('#editId').value,
      specialty: $('#editSpecialty').value.trim(),
      session_fee: $('#editFee').value,
      bio: $('#editBio').value.trim(),
      active: $('#editActive').checked ? '1' : '0'
    });
    $('#editModal').hidden = true;
    toast(res.message);
    await refresh();
  } catch (err) {
    $('#editErr').textContent = err.message;
    $('#editErr').hidden = false;
  }
  btn.disabled = false;
});

$('#addForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('#addBtn');
  btn.disabled = true;
  try {
    const res = await api('api/admin.php', {
      action: 'trainer_add',
      name: $('#addName').value.trim(),
      email: $('#addEmail').value.trim(),
      phone: $('#addPhone').value.trim(),
      specialty: $('#addSpecialty').value.trim(),
      session_fee: $('#addFee').value,
      bio: $('#addBio').value.trim()
    });
    $('#addModal').hidden = true;
    toast(res.message);
    await refresh();
  } catch (err) {
    $('#addErr').textContent = err.message;
    $('#addErr').hidden = false;
  }
  btn.disabled = false;
});
