// Helper bersama untuk semua halaman: token, fetch ke API Laravel, error validasi.
(function () {
  const BASE = (window.FLIPPLAY_CONFIG?.API_BASE_URL || '').replace(/\/$/, '');
  const TK = 'flipplay_token', UK = 'flipplay_user', FK = 'flipplay_flash';

  class ApiError extends Error {
    constructor(message, status = 0, errors = {}) { super(message); this.status = status; this.errors = errors; }
  }

  // Membuat elemen dengan textContent (aman dari XSS, tanpa innerHTML)
  const h = (tag, attrs = {}, ...kids) => {
    const el = document.createElement(tag);
    for (const [k, v] of Object.entries(attrs)) el.setAttribute(k, v);
    el.append(...kids.filter((k) => k != null));
    return el;
  };

  const FP = {
    ApiError, h,
    token: () => localStorage.getItem(TK),
    user() { try { return FP.token() ? JSON.parse(localStorage.getItem(UK)) : null; } catch { return null; } },
    isCreator: () => FP.user()?.role === 'creator',
    save(token, user) { localStorage.setItem(TK, token || FP.token()); localStorage.setItem(UK, JSON.stringify(user)); },
    clear() { localStorage.removeItem(TK); localStorage.removeItem(UK); },

    // Semua request lewat sini: token dilampirkan otomatis bila ada
    async api(path, { method = 'GET', body, auth = true } = {}) {
      const headers = { Accept: 'application/json' };
      if (auth && FP.token()) headers.Authorization = `Bearer ${FP.token()}`;
      let payload;
      if (body instanceof FormData) payload = body; // jangan set Content-Type: browser mengisi boundary
      else if (body) { headers['Content-Type'] = 'application/json'; payload = JSON.stringify(body); }
      let res;
      try { res = await fetch(BASE + path, { method, headers, body: payload }); }
      catch { throw new ApiError('Tidak dapat terhubung ke server. Pastikan API berjalan dan CORS sudah diatur.'); }
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new ApiError(data.message || `Terjadi kesalahan (${res.status})`, res.status, data.errors || {});
      return data;
    },

    async logout() { // panggil endpoint logout, lalu hapus token lokal
      try { await FP.api('/auth/logout', { method: 'POST' }); } catch { /* token lokal tetap dihapus */ }
      FP.clear();
    },

    // Pesan singkat (toast); flash = pesan yang tampil di halaman berikutnya
    toast(msg, type = 'ok') {
      const n = h('div', { class: `fp-toast ${type}` }, msg);
      document.body.append(n); setTimeout(() => n.remove(), 5000);
    },
    flash(msg, type = 'ok') { sessionStorage.setItem(FK, JSON.stringify({ msg, type })); },
    showFlash() {
      const f = sessionStorage.getItem(FK); sessionStorage.removeItem(FK);
      if (f) { const { msg, type } = JSON.parse(f); FP.toast(msg, type); }
    },

    // Sesi habis / token ditolak: bersihkan lalu arahkan ke halaman masuk
    expired(e) {
      if (e.status !== 401 || !FP.token()) return false;
      FP.clear(); FP.flash('Sesi berakhir, silakan masuk lagi.', 'err'); location.href = 'masuk.html';
      return true;
    },

    showErrors(form, e) { // error validasi 422 tampil per field
      form.querySelectorAll('.err[data-for]').forEach((s) => (s.textContent = ''));
      form.querySelector('.form-msg').textContent = e ? e.message : '';
      for (const [key, msgs] of Object.entries(e?.errors || {})) {
        const s = form.querySelector(`.err[data-for="${key.split('.')[0]}"]`);
        if (s) s.textContent = msgs[0];
      }
    },
    async submit(form, work) { // loading state pada tombol submit
      const btn = form.querySelector('button[type=submit]'), label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Memproses…'; FP.showErrors(form, null);
      try { await work(); }
      catch (e) { if (!FP.expired(e)) FP.showErrors(form, e); }
      finally { btn.disabled = false; btn.textContent = label; }
    },
  };
  window.FP = FP;
  document.addEventListener('DOMContentLoaded', FP.showFlash);
})();
