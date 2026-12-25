/* PulseGym — Create account Member New */
const form = $('#regForm');
const errBox = $('#regErr');
const btn = $('#regBtn');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  errBox.hidden = true;
  btn.disabled = true;
  try {
    const res = await api('api/auth.php', {
      action: 'register',
      name: $('#name').value.trim(),
      email: $('#email').value.trim(),
      phone: $('#phone').value.trim(),
      gender: $('#gender').value,
      password: $('#password').value
    });
    window.location.href = res.home;
  } catch (err) {
    errBox.textContent = err.message;
    errBox.hidden = false;
    btn.disabled = false;
  }
});
