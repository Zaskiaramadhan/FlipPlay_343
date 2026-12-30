# FlipPlay

Platform katalog **anime, manga, dan light novel** yang dikembangkan bertahap selama Praktikum Pemrograman Web, Universitas Muhammadiyah Malang (Laboratorium Informatika, 2026).
Dari landing page statis, berkembang menjadi prototype OOP, REST API Laravel dengan autentikasi JWT, lalu frontend yang terhubung ke API.

**Pengembang:** Zaskia Ramadhani, NIM 202410370110343

## Ringkasan per modul

| Modul | Folder | Teknologi | Isi |
|---|---|---|---|
| 1 | (menjadi dasar Modul 2, tidak ada folder terpisah) | HTML, Tailwind CSS v4 | Landing page FlipPlay: hero, fitur, katalog kategori, form kontak |
| 2 | `FlipPlay-M2-343` | HTML, Tailwind v4, CSS biasa, JavaScript, AniList GraphQL | Form pencarian di beranda membuka halaman **The Vibe Grid** (`Api.html`): pencarian judul, filter jenis, dan *Aura-Based Discovery* |
| 3 | `Fliplay-M3-343` | PHP 8 OOP (terminal) | Prototype backend engine: class `Media` (abstract), `Anime`, `Manga`, `LightNovel`, `Aura`, `User`, dan service `Library` |
| 4 | `FlipPlay-M4-343` | Laravel, Eloquent, SQLite | REST API: CRUD media, koleksi pengguna (relasi many-to-many), Form Request, API Resource, seeder |
| 5 | `FlipPlay-M5-343` | + JWT, middleware, file storage | Autentikasi JWT, role `user`/`creator`, **Creator Studio**, upload cover, CORS, koleksi Postman |
| 6 | `FlipPlay-M6-343` | Backend M5 + frontend M2 | Frontend tersambung ke API: login, role-based UI, upload `FormData`, loading dan error state, dokumentasi |

**Versi akhir yang dipakai untuk demo adalah `FlipPlay-M6-343`.** Folder M4 dan M5 disimpan sebagai riwayat pengerjaan dan masing-masing berdiri sendiri.

## Struktur repo
```
FlipPlay_343/
├── FlipPlay-M2-343/     # frontend asli Modul 2 (tidak diubah)
├── Fliplay-M3-343/      # prototype PHP OOP (index.php + src/)
├── FlipPlay-M4-343/     # Laravel REST API (tanpa autentikasi)
├── FlipPlay-M5-343/     # + JWT, role, Creator Studio, upload
├── FlipPlay-M6-343/     # versi akhir
│   ├── app/ routes/ config/ database/   # backend Laravel
│   ├── frontend/src/                    # tampilan M2 + integrasi API
│   ├── docs/API.md                      # dokumentasi endpoint
│   └── postman/                         # koleksi pengujian
└── README.md
```

## Arsitektur versi akhir
```
Browser ── Live Server :5501 (frontend M2 + integrasi)
              │  fetch + header Authorization: Bearer <JWT>
              ▼
        Laravel API :8000  ── auth:api ── role:creator ── SQLite
              │
              └── storage/app/public/covers  →  /storage/covers/... (URL publik)
```
Frontend dan backend hanya berkomunikasi lewat HTTP dan JSON. Backend mengizinkan alamat frontend lewat CORS (`CORS_ALLOWED_ORIGINS`), dan alamat API frontend diatur di satu tempat: `frontend/src/config.js`.

## Fitur versi akhir (Modul 6)
- Register dan login. Token JWT disimpan di browser dan dilampirkan ke setiap request protected. Logout memanggil endpoint dan menghapus token.
- Role `user` dan `creator`. Role selalu `user` saat register, akun creator dibuat lewat seeder.
- **Creator Studio** (hanya creator): tambah, lihat, dan hapus konten milik sendiri, dengan upload cover.
- Upload cover divalidasi (jpg, jpeg, png, webp, maks. 2 MB), disimpan di disk `public`, dan tampil lewat `cover_url`.
- Katalog publik dengan pencarian, filter jenis, pengurutan (terbaru, skor, tahun, judul), dan paginasi.
- Koleksi pribadi per pengguna.
- Loading state dan pesan error (termasuk error validasi 422 per kolom) di seluruh proses fetch.
- Halaman **The Vibe Grid** (AniList) dari Modul 2 tetap berfungsi.

## Menjalankan proyek

### Versi akhir (disarankan)
Prasyarat: PHP 8.3+, Composer, Node.js, VS Code dengan ekstensi Live Server.
```bash
cd FlipPlay-M6-343
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve                 # http://127.0.0.1:8000
```
Pastikan `.env` berisi `APP_URL=http://127.0.0.1:8000` dan `CORS_ALLOWED_ORIGINS=http://127.0.0.1:5501,http://localhost:5501`. Setelah mengubah `.env`, jalankan `php artisan config:clear`.

Frontend: buka folder `FlipPlay-M6-343/frontend` di VS Code, klik kanan `src/index.html`, lalu **Open with Live Server** (port 5501).
Jika desain diubah: `cd frontend && npm install && npm run build` (Tailwind).

### Modul lain
| Modul | Perintah |
|---|---|
| 2 | `cd FlipPlay-M2-343 && npm install && npm run build`, lalu buka `src/index.html` dengan Live Server |
| 3 | `php Fliplay-M3-343/index.php` (berjalan di terminal) |
| 4 dan 5 | seperti versi akhir (M5 memerlukan `jwt:secret` dan `storage:link`) |

### Akun demo (password: `password`)
| Email | Role |
|---|---|
| alice@example.com, bob@example.com | user |
| creator@example.com, creator2@example.com | creator |

## Dokumentasi dan pengujian
- Dokumentasi endpoint (method, endpoint, Auth, Role, deskripsi): [`FlipPlay-M6-343/docs/API.md`](FlipPlay-M6-343/docs/API.md)
- Postman: `FlipPlay-M6-343/postman/FlipPlay-M5.postman_collection.json` (7 folder: autentikasi, public/protected, koleksi, role, Creator Studio, upload, logout).
- Pengujian frontend dilakukan manual lewat browser: alur daftar, login, role-based UI, upload, dan logout.
