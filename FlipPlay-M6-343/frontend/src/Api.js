// ===== The Vibe Grid — api.js =====
// Sumber data: AniList GraphQL API (tanpa API key untuk data publik)
// Dokumentasi: https://docs.anilist.co/
// AniList memakai GraphQL: satu endpoint, request POST, dan isi datanya
// ditentukan sendiri lewat query.

const API_URL = "https://graphql.anilist.co";

// Query GraphQL: ambil 25 judul terpopuler untuk tipe & format tertentu
const MEDIA_QUERY = `
  query ($type: MediaType, $format: MediaFormat) {
    Page(page: 1, perPage: 25) {
      media(type: $type, format: $format, sort: POPULARITY_DESC) {
        id
        title { romaji english }
        coverImage { large }
        averageScore
        episodes
        chapters
        volumes
        startDate { year }
        genres
        siteUrl
      }
    }
  }
`;

// ---------- Elemen DOM ----------
const searchForm = document.getElementById("search-form");
const searchInput = document.getElementById("search-input");
const typeSelect = document.getElementById("type-select");
const auraList = document.getElementById("aura-list");
const auraDesc = document.getElementById("aura-desc");
const resultInfo = document.getElementById("result-info");
const statusBox = document.getElementById("status");
const grid = document.getElementById("grid");

// ---------- State ----------
const state = {
  items: [], // semua data hasil fetch (sudah dinormalisasi)
  query: "", // kata kunci Unified Search
  aura: "semua", // aura yang sedang aktif
  type: "semua", // filter jenis (Anime / Manga / Light Novel)
};

// ---------- Definisi Aura ----------
// Setiap aura = fungsi test() yang menentukan apakah sebuah judul cocok.
const hasGenre = (item, daftar) => item.genres.some((g) => daftar.includes(g));

const AURAS = {
  semua: {
    label: "Semua",
    desc: "Semua judul populer, tanpa saringan aura.",
    test: () => true,
  },
  energy: {
    label: "High Energy",
    desc: "Aksi, petualangan, dan olahraga untuk jiwa yang butuh adrenalin.",
    test: (item) => hasGenre(item, ["Action", "Adventure", "Sports"]),
  },
  melancholy: {
    label: "Melancholy",
    desc: "Drama, romansa, dan slice of life yang pelan-pelan menusuk hati.",
    test: (item) => hasGenre(item, ["Drama", "Romance", "Slice of Life"]),
  },
  binge: {
    label: "Binge Mode",
    desc: "Panjang dan bikin lupa waktu: anime 24+ episode, manga 100+ chapter, atau 10+ volume.",
    test: (item) =>
      item.kind === "Anime"
        ? item.episodes >= 24
        : item.chapters >= 100 || item.volumes >= 10,
  },
  mind: {
    label: "Mind Bender",
    desc: "Misteri, thriller, dan sci-fi yang memaksa otak bekerja keras.",
    test: (item) =>
      hasGenre(item, ["Mystery", "Thriller", "Psychological", "Sci-Fi"]),
  },
};

// ---------- Helper ----------
// Mencegah teks dari API disisipkan sebagai HTML mentah
function escapeHtml(teks) {
  return String(teks)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}

// Ubah data mentah AniList menjadi bentuk yang lebih sederhana
function normalize(media, kind) {
  return media.map((m) => {
    // Teks kecil di bawah judul: episode (anime) atau chapter/volume (manga & novel)
    let jumlahLabel = "";
    if (m.episodes) jumlahLabel = `${m.episodes} eps`;
    else if (m.chapters) jumlahLabel = `${m.chapters} ch`;
    else if (m.volumes) jumlahLabel = `${m.volumes} vol`;

    return {
      id: `${kind}-${m.id}`,
      title: m.title.english || m.title.romaji,
      image: m.coverImage.large,
      score: m.averageScore ? m.averageScore / 10 : null, // skala 0-100 -> 0-10
      kind,
      year: m.startDate?.year,
      episodes: m.episodes || 0,
      chapters: m.chapters || 0,
      volumes: m.volumes || 0,
      countText: jumlahLabel,
      genres: m.genres,
      url: m.siteUrl,
    };
  });
}

// ---------- Fetch API ----------
async function fetchMedia(variables, kind) {
  const response = await fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
    body: JSON.stringify({ query: MEDIA_QUERY, variables }),
  });

  if (!response.ok) {
    throw new Error(
      `Server AniList menjawab dengan status ${response.status}.`,
    );
  }

  const json = await response.json();

  // GraphQL bisa membalas status 200 tapi berisi daftar error
  if (json.errors) {
    throw new Error(json.errors[0].message);
  }

  return normalize(json.data.Page.media, kind);
}

async function loadData() {
  showLoading();

  try {
    // Ambil anime, manga, dan light novel secara bersamaan
    const [anime, manga, novel] = await Promise.all([
      fetchMedia({ type: "ANIME" }, "Anime"),
      fetchMedia({ type: "MANGA", format: "MANGA" }, "Manga"),
      fetchMedia({ type: "MANGA", format: "NOVEL" }, "Light Novel"),
    ]);

    state.items = [...anime, ...manga, ...novel];
    renderAuraButtons();
    render();
  } catch (error) {
    showError(error.message);
  }
}

// ---------- Tampilan status ----------
function showLoading() {
  grid.innerHTML = "";
  resultInfo.textContent = "";
  statusBox.innerHTML = `
    <div class="status" role="status">
      <div class="spinner" aria-hidden="true"></div>
      <h2>Memuat The Vibe Grid...</h2>
      <p>Sebentar ya, kami sedang mengambil data dari AniList.</p>
    </div>`;
}

function showError(pesan) {
  grid.innerHTML = "";
  resultInfo.textContent = "";
  statusBox.innerHTML = `
    <div class="status error" role="alert">
      <h2>Gagal memuat data</h2>
      <p>${escapeHtml(pesan)} Periksa koneksi internetmu lalu coba lagi.</p>
      <button type="button" class="btn" id="retry-btn">Coba lagi</button>
    </div>`;
}

function showEmpty() {
  statusBox.innerHTML = `
    <div class="status">
      <h2>Tidak ada judul yang cocok</h2>
      <p>Coba kata kunci lain, ganti aura, atau pilih jenis "Semua".</p>
      <button type="button" class="btn" id="reset-btn">Reset pencarian</button>
    </div>`;
}

// ---------- Filter: Unified Search + Aura + Jenis ----------
function getVisibleItems() {
  const kata = state.query.trim().toLowerCase();
  const aura = AURAS[state.aura];

  return state.items.filter((item) => {
    const cocokJudul = item.title.toLowerCase().includes(kata);
    const cocokAura = aura.test(item);
    const cocokJenis = state.type === "semua" || item.kind === state.type;
    return cocokJudul && cocokAura && cocokJenis;
  });
}

// ---------- Render ----------
function cardTemplate(item) {
  const skor = item.score ? item.score.toFixed(1) : "N/A";
  const meta = [item.year, item.countText].filter(Boolean).join(" · ");
  const tags = item.genres
    .slice(0, 3)
    .map((g) => `<li>${escapeHtml(g)}</li>`)
    .join("");

  return `
    <li>
      <article class="card">
        <div class="card-img">
          <img src="${escapeHtml(item.image)}" alt="Poster ${escapeHtml(item.title)}" loading="lazy" />
          <span class="badge">${escapeHtml(item.kind)}</span>
          <span class="score">&#9733; ${skor}</span>
        </div>
        <div class="card-body">
          <h3 class="card-title">${escapeHtml(item.title)}</h3>
          <p class="card-meta">${escapeHtml(meta || "Info belum tersedia")}</p>
          <ul class="tags">${tags}</ul>
          <a class="card-link" href="${escapeHtml(item.url)}" target="_blank" rel="noopener noreferrer">Lihat detail &rarr;</a>
        </div>
      </article>
    </li>`;
}

function render() {
  const tampil = getVisibleItems();

  resultInfo.textContent = `Menampilkan ${tampil.length} dari ${state.items.length} judul`;
  auraDesc.textContent = AURAS[state.aura].desc;

  if (tampil.length === 0) {
    grid.innerHTML = "";
    showEmpty();
    return;
  }

  statusBox.innerHTML = "";
  grid.innerHTML = tampil.map(cardTemplate).join("");
}

function renderAuraButtons() {
  // Hitung jumlah judul per aura dengan filter().length
  auraList.innerHTML = Object.entries(AURAS)
    .map(([key, aura]) => {
      const jumlah = state.items.filter(aura.test).length;
      return `
        <button type="button" class="aura-btn" data-aura="${key}" aria-pressed="${key === state.aura}">
          ${aura.label}
          <span class="aura-count">${jumlah}</span>
        </button>`;
    })
    .join("");
}

function updateAuraPressed() {
  auraList.querySelectorAll(".aura-btn").forEach((btn) => {
    btn.setAttribute("aria-pressed", btn.dataset.aura === state.aura);
  });
}

function resetFilters() {
  state.query = "";
  state.aura = "semua";
  state.type = "semua";
  searchInput.value = "";
  typeSelect.value = "semua";
  updateAuraPressed();
  render();
}

// ---------- Event Handling ----------
// 1) input: Unified Search real-time
searchInput.addEventListener("input", (e) => {
  state.query = e.target.value;
  render();
});

// 2) submit: cegah reload halaman saat menekan Enter
searchForm.addEventListener("submit", (e) => {
  e.preventDefault();
});

// 3) change: filter jenis
typeSelect.addEventListener("change", (e) => {
  state.type = e.target.value;
  render();
});

// 4) click: tombol Aura (event delegation)
auraList.addEventListener("click", (e) => {
  const btn = e.target.closest(".aura-btn");
  if (!btn) return;

  state.aura = btn.dataset.aura;
  updateAuraPressed();
  render();
});

// 5) click: tombol "Coba lagi" & "Reset pencarian"
statusBox.addEventListener("click", (e) => {
  if (e.target.id === "retry-btn") loadData();
  if (e.target.id === "reset-btn") resetFilters();
});

// ---------- Inisialisasi ----------
// Terima kiriman dari form di index.html, contoh: api.html?q=naruto&jenis=Anime
function applyUrlParams() {
  const params = new URLSearchParams(window.location.search);
  const q = params.get("q");
  const jenis = params.get("jenis");

  if (q) {
    state.query = q;
    searchInput.value = q;
  }
  if (jenis && [...typeSelect.options].some((o) => o.value === jenis)) {
    state.type = jenis;
    typeSelect.value = jenis;
  }
}

applyUrlParams();
loadData();
