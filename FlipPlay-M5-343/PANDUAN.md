# FlipPlay Modul 5

Salin folder FlipPlay-M4-343 (misal jadi FlipPlay-M5-343), lalu timpa dengan file dari paket ini.

## Urutan perintah (di folder project)
0. php -v   (minimal PHP 8.3)
1. composer install
2. Jika belum ada .env: copy .env.example .env, lalu php artisan key:generate
3. composer require php-open-source-saver/jwt-auth
4. php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
5. php artisan jwt:secret
6. Di .env set: APP_URL=http://127.0.0.1:8000
7. php artisan storage:link
8. php artisan migrate:fresh --seed   (menghapus data lama)
9. php artisan serve

## Postman
Import postman/FlipPlay-M5.postman_collection.json, jalankan berurutan dari atas.
Token tersimpan otomatis. Pada request upload, pilih file di Body > form-data > cover.
Sebelum mengulang dari awal, jalankan lagi langkah 8.

## Akun (password: password)
alice@example.com, bob@example.com (user); creator@example.com, creator2@example.com (creator)
