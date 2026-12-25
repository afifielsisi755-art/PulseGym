/* PulseGym — Log in */
const form = $('#loginForm');
const errBox = $('#loginErr');
const btn = $('#loginBtn');

/* الضغط على account simulated يملأ الحقول */
$$('.demo-pick').forEach(b => b.addEventListener('click', () => {
  $('#email').value = b.dataset.email;
  $('#password').value = '123456';
  $('#password').focus();
}));

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  errBox.hidden = true;
  btn.disabled = true;
  try {
    const res = await api('api/auth.php', {
      action: 'login',
      email: $('#email').value.trim(),
      password: $('#password').value
    });
    window.location.href = res.home;
  } catch (err) {
    errBox.textContent = err.message;
    errBox.hidden = false;
    btn.disabled = false;
  }
});
