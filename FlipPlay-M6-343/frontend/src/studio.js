// Creator Studio: hanya untuk role creator
(function () {
  const { h, api } = FP;
  const $ = (s, r = document) => r.querySelector(s);

  function deny(msg) { FP.flash(msg, 'err'); location.replace(FP.user() ? 'index.html' : 'masuk.html'); }

  // 1) cek cepat dari data lokal, 2) pastikan ke server lewat /auth/me
  async function guard() {
    if (!FP.token()) return deny('Silakan masuk terlebih dahulu.');
    try {
      const { user } = await api('/auth/me');
      FP.save(null, user);
      if (user.role !== 'creator') return deny('Creator Studio hanya untuk role creator.');
      mount();
    } catch (e) { if (!FP.expired(e)) $('#app').replaceChildren(h('p', { class: 'fp-state err' }, e.message)); }
  }

  function mount() {
    $('#app').replaceChildren($('#tpl-studio').content.cloneNode(true));
    const f = $('#studio-form');
    const sync = () => f.querySelectorAll('[data-types]').forEach((l) => (l.hidden = !l.dataset.types.split(',').includes(f.elements.type.value)));
    sync(); f.elements.type.addEventListener('change', sync);
    f.elements.cover.addEventListener('change', () => {
      const file = f.elements.cover.files[0], img = $('#cover-preview');
      img.hidden = !file; if (file) img.src = URL.createObjectURL(file);
    });
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      FP.submit(f, async () => {
        const fd = new FormData(); // upload file harus FormData
        for (const k of ['title', 'type', 'year', 'score', 'episodes', 'chapters', 'volumes']) {
          const v = f.elements[k].value.trim(), lab = f.elements[k].closest('[data-types]');
          if (v && !lab?.hidden) fd.append(k, v);
        }
        f.elements.genres.value.split(',').map((s) => s.trim()).filter(Boolean).forEach((g) => fd.append('genres[]', g));
        if (f.elements.cover.files[0]) fd.append('cover', f.elements.cover.files[0]);
        await api('/studio/media', { method: 'POST', body: fd });
        FP.flash('Konten berhasil ditambahkan.'); location.href = 'index.html#katalog'; // tampil di halaman utama
      });
    });
    $('#mine').addEventListener('click', async (e) => {
      const id = e.target.dataset.del;
      if (!id || !confirm('Hapus konten ini?')) return;
      e.target.disabled = true;
      try { await api('/studio/media/' + id, { method: 'DELETE' }); FP.toast('Konten dihapus.'); loadMine(); }
      catch (er) { if (!FP.expired(er)) { FP.toast(er.message, 'err'); e.target.disabled = false; } }
    });
    loadMine();
  }

  async function loadMine() {
    const st = $('#mine-state'); st.textContent = 'Memuat konten…'; st.className = 'fp-state'; $('#mine').replaceChildren();
    try {
      const { data } = await api('/studio/media');
      st.textContent = data.length ? '' : 'Belum ada konten.';
      $('#mine').replaceChildren(...data.map((m) => h('div', { class: 'fp-row' },
        m.cover_url ? h('img', { src: m.cover_url, alt: m.title }) : h('div', { class: 'fp-ph' }, m.title[0]),
        h('span', {}, `${m.title} (${m.type}, ${m.year})`),
        m.cover_url ? h('a', { href: m.cover_url, target: '_blank', rel: 'noopener' }, 'Buka file') : h('em', {}, 'tanpa cover'),
        h('button', { class: 'fp-btn', 'data-del': m.id }, 'Hapus'))));
    } catch (e) { if (!FP.expired(e)) { st.textContent = e.message; st.className = 'fp-state err'; } }
  }
  guard();
})();
