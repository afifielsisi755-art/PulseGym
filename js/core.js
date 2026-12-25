/* PulseGym — all ما تحتاجه all صفحة: نداء API, تنبيه, Menu, Log out */
const $  = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

/* نداء one لكل الـ API. أي خطأ يصل كـ Error برسالة عربية جاهزة للعرض. */
async function api(path, data) {
  const opt = data
    ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }
    : { method: 'GET' };
  const res = await fetch(path, opt);
  let json = {};
  try { json = await res.json(); } catch (e) { /* رد not JSON */ }
  if (!res.ok || json.ok === false) {
    const err = new Error(json.error || 'Could not complete the request. Please try again.');
    err.status = res.status;
    throw err;
  }
  return json;
}

let toastTimer = null;
function toast(msg, bad = false) {
  let el = $('#toast');
  if (!el) {
    el = document.createElement('div');
    el.id = 'toast';
    el.className = 'toast';
    document.body.appendChild(el);
  }
  el.textContent = msg;
  el.classList.toggle('bad', !!bad);
  el.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('show'), 3800);
}

/* Log out from أي مكان */
document.addEventListener('click', async (e) => {
  const lo = e.target.closest('[data-logout]');
  if (!lo) return;
  e.preventDefault();
  try { await api('api/auth.php', { action: 'logout' }); } catch (err) { /* نكمل Log out محلياً */ }
  window.location.href = 'login.php';
});

/* قائمة account */
document.addEventListener('click', (e) => {
  const av = e.target.closest('#avBtn');
  $$('.dd').forEach(d => { if (!av || !d.contains(av)) d.classList.remove('open'); });
  if (av) av.closest('.dd').classList.toggle('open');
});

/* قائمة الجوال */
const menuBtn = $('#menuBtn');
if (menuBtn) menuBtn.addEventListener('click', () => document.body.classList.toggle('nav-open'));

/* Search سريع داخل الجدول first in page */
const gsearch = $('#gsearch');
if (gsearch) {
  gsearch.addEventListener('input', () => {
    const term = gsearch.value.trim().toLowerCase();
    const table = $('#pg table');
    if (!table) return;
    $$('tbody tr', table).forEach(tr => {
      tr.hidden = term !== '' && !tr.textContent.toLowerCase().includes(term);
    });
  });
}
