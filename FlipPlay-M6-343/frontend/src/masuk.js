// Halaman register & login
(function () {
  if (FP.token()) location.replace('index.html'); // sudah login

  async function login(creds) {
    const d = await FP.api('/auth/login', { method: 'POST', auth: false, body: creds });
    FP.save(d.token, d.user); // simpan token JWT
    FP.flash(`Selamat datang, ${d.user.name}!`);
    location.href = 'index.html';
  }
  const form = (id) => document.getElementById(id);
  form('login-form').addEventListener('submit', (e) => {
    e.preventDefault(); const f = e.target;
    FP.submit(f, () => login(Object.fromEntries(new FormData(f))));
  });
  form('register-form').addEventListener('submit', (e) => {
    e.preventDefault(); const f = e.target;
    FP.submit(f, async () => {
      const data = Object.fromEntries(new FormData(f)); // role tidak dikirim: server menetapkan user
      await FP.api('/auth/register', { method: 'POST', auth: false, body: data });
      await login({ email: data.email, password: data.password });
    });
  });
})();
