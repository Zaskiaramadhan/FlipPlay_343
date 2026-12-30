# Dokumentasi Endpoint FlipPlay API

Base URL lokal: `http://127.0.0.1:8000/api`. Semua request memakai header `Accept: application/json`.
Auth "Bearer" berarti header `Authorization: Bearer <token>` (token dari login).

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | /auth/register | Tidak | - | Daftar akun baru (role otomatis `user`; field `role` diabaikan) |
| POST | /auth/login | Tidak | - | Login, mengembalikan `user` dan `token` JWT |
| GET | /auth/me | Bearer | user, creator | Profil pengguna yang sedang login |
| POST | /auth/logout | Bearer | user, creator | Mematikan token (masuk blacklist) |
| GET | /media | Tidak | - | Katalog konten. Query: `search`, `type`, `sort` (latest/score/year/title), `page`, `per_page` |
| GET | /media/{id} | Tidak | - | Detail satu konten |
| GET | /users | Bearer | user, creator | Daftar pengguna |
| GET | /users/{id} | Bearer | user, creator | Detail pengguna (hanya akun sendiri) |
| GET | /users/{id}/collection | Bearer | user, creator | Koleksi milik sendiri |
| POST | /users/{id}/collection | Bearer | user, creator | Tambah konten ke koleksi (`media_id`) |
| DELETE | /users/{id}/collection/{media} | Bearer | user, creator | Hapus konten dari koleksi |
| GET | /studio/media | Bearer | creator | Daftar konten milik creator |
| POST | /studio/media | Bearer | creator | Tambah konten. Kirim `multipart/form-data`; `cover` opsional (jpg/jpeg/png/webp, maks. 2 MB) |
| GET | /studio/media/{id} | Bearer | creator | Detail konten milik sendiri |
| PATCH | /studio/media/{id} | Bearer | creator | Ubah konten milik sendiri. Dengan file: `POST` + field `_method=PATCH` |
| DELETE | /studio/media/{id} | Bearer | creator | Hapus konten milik sendiri beserta file cover |

## Kode respons
200/201 berhasil · 401 belum login atau token tidak valid · 403 role/kepemilikan tidak sesuai · 404 tidak ditemukan · 405 method tidak didukung · 409 data sudah ada (koleksi) · 422 validasi gagal (`errors` per field).

Contoh 422: `{"message":"...","errors":{"title":["The title field is required."]}}`
Konten yang punya cover mengembalikan `cover_path` dan `cover_url` (URL publik).
