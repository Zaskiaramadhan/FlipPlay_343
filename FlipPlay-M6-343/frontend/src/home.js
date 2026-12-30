// Halaman utama (index.html): menu sesuai login + konten dari API Laravel
(function () {
  const { h, api, user, isCreator } = FP;
  const $ = (s, r = document) => r.querySelector(s);
  const state = { page: 1 };

  function renderNav() {
    const u = user();
    $('#auth-area').replaceChildren(...(u
      ? [h('span', { class: 'fp-who' }, `${u.name} (${u.role})`), h('button', { class: 'fp-btn', id: 'fp-logout' }, 'Keluar')]
      : [h('a', { class: 'fp-btn', href: 'masuk.html' }, 'Masuk / Daftar')]));
    if (isCreator() && !$('#fp-studio-link')) { // Creator Studio hanya muncul untuk role creator
      $('nav ul').append(h('li', { id: 'fp-studio-link' }, h('a', { class: 'block rounded-full px-5 py-2 hover:bg-white/20', href: 'studio.html' }, 'Creator Studio')));
      $('nav details ul')?.append(h('li', {}, h('a', { class: 'block rounded-lg px-3 py-2 hover:bg-paper', href: 'studio.html' }, 'Creator Studio')));
    }
  }
  $('#auth-area').addEventListener('click', async (e) => {
    if (e.target.id !== 'fp-logout') return;
    e.target.disabled = true; e.target.textContent = 'Keluar…';
    await FP.logout(); FP.flash('Anda sudah keluar.'); location.reload();
  });

  const card = (m) => h('li', { class: 'fp-card' },
    m.cover_url ? h('img', { src: m.cover_url, alt: m.title, loading: 'lazy' }) : h('div', { class: 'fp-ph' }, m.title[0]),
    h('div', { class: 'fp-info' },
      h('h4', {}, m.title),
      h('p', {}, `${m.type} · ${m.year} · ★ ${m.score ?? '-'}`),
      h('p', { class: 'fp-tags' }, (m.genres || []).join(', '))));

  async function loadKonten() {
    const q = new URLSearchParams({ page: state.page, per_page: 8 });
    for (const [k, v] of new FormData($('#fp-filters'))) if (v) q.set(k, v);
    const st = $('#fp-state');
    st.textContent = 'Memuat konten…'; st.className = 'fp-state'; $('#fp-grid').replaceChildren();
    try {
      const { data, meta } = await api('/media?' + q);
      $('#fp-grid').replaceChildren(...data.map(card));
      st.textContent = data.length ? '' : 'Belum ada konten.';
      $('#fp-page').textContent = `Halaman ${meta.current_page} / ${meta.last_page}`;
      $('#fp-prev').disabled = meta.current_page <= 1;
      $('#fp-next').disabled = meta.current_page >= meta.last_page;
    } catch (e) { st.textContent = e.message; st.className = 'fp-state err'; }
  }
  $('#fp-prev').onclick = () => { state.page--; loadKonten(); };
  $('#fp-next').onclick = () => { state.page++; loadKonten(); };
  let deb;
  $('#fp-filters').addEventListener('input', () => { clearTimeout(deb); deb = setTimeout(() => { state.page = 1; loadKonten(); }, 300); });

  renderNav(); loadKonten();
  if (FP.token()) { // pastikan token & role masih sah menurut server
    api('/auth/me').then(({ user: u }) => { FP.save(null, u); renderNav(); })
      .catch((e) => { if (e.status === 401) { FP.clear(); location.reload(); } });
  }
})();
