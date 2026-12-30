# FlipPlay (Modul 6): Frontend + Laravel REST API

Katalog anime/manga/light novel. Backend Laravel (JWT, role user/creator, upload cover) dan frontend Modul 2 (HTML, Tailwind, JavaScript murni di Live Server) yang terhubung lewat `fetch`.

## Teknologi
Laravel 12, JWT (`php-open-source-saver/jwt-auth`), SQLite/MySQL, HTML + Tailwind v4 + JavaScript murni (Live Server).

## Struktur folder
```
FlipPlay-M6-343/
├── app/ routes/ config/ database/   # backend Laravel (API)
├── frontend/                        # tampilan FlipPlay dari Modul 2 + integrasi API
│   └── src/ index.html, masuk.html, studio.html, config.js,
│            flipplay-api.js, home.js, masuk.js, studio.js, integrasi.css
├── docs/API.md                      # dokumentasi endpoint
└── postman/                         # Postman Collection
```

## Menjalankan backend
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve        # http://127.0.0.1:8000
```
Setelah mengubah `.env` (misalnya `CORS_ALLOWED_ORIGINS`), jalankan `php artisan config:clear`.

## Menjalankan frontend
1. (Sekali saja, hanya bila mengubah desain) `cd frontend && npm install && npm run build`.
2. Buka folder `frontend` di VS Code, klik kanan `src/index.html`, pilih **Open with Live Server** (port 5501, lihat `.vscode/settings.json`).
3. Alamat API diatur di satu tempat: `frontend/src/config.js` (`API_BASE_URL`).
4. Alamat Live Server harus terdaftar di backend: `CORS_ALLOWED_ORIGINS` pada `.env`.

## Akun demo (password: `password`)
| Email | Role |
|---|---|
| alice@example.com | user |
| creator@example.com | creator |
Akun baru dari halaman Daftar selalu memiliki role `user`.

## Pengujian API
Import `postman/FlipPlay-M5.postman_collection.json` dan environment-nya. Dokumentasi endpoint: [docs/API.md](docs/API.md).

## Deployment (opsional)
Backend (Railway) diisi `APP_URL`, `APP_KEY`, `JWT_SECRET`, konfigurasi database, dan `CORS_ALLOWED_ORIGINS=<URL frontend>`. Frontend (Vercel, root `frontend`) diisi `VITE_API_BASE_URL=<URL backend>/api`. Catatan: disk server Railway bersifat sementara, jadi file upload perlu volume.
