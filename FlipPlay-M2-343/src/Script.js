// ===== script.js — interaksi untuk index.html =====
// Form "Cari cerita favoritmu": saat "Cari sekarang" ditekan,
// buka api.html dan kirim kata kunci + jenis lewat URL.
// api.js di halaman tujuan akan langsung memanggil API dan menampilkan hasilnya.

const searchForm = document.querySelector('form[role="search"]');
const judulInput = document.getElementById("judul");
const jenisSelect = document.getElementById("jenis");

searchForm.addEventListener("submit", (e) => {
  e.preventDefault(); // cegah reload halaman

  const params = new URLSearchParams();
  const kataKunci = judulInput.value.trim();
  const jenis = jenisSelect.value;

  if (kataKunci) params.set("q", kataKunci);
  // Jikan hanya punya anime, manga, dan light novel (tidak ada drama)
  if (["Anime", "Manga", "Light Novel"].includes(jenis)) {
    params.set("jenis", jenis);
  }

  const query = params.toString();
  window.location.href = query ? `api.html?${query}` : "api.html";
});
