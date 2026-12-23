<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MediaSeeder::class);

        // Alice dibiarkan kosong supaya skenario koleksi di Postman bisa dijalankan dari awal
        User::factory()->create(['name' => 'Alice', 'email' => 'alice@example.com']);

        // Bob sudah punya koleksi, supaya relasi many-to-many langsung terlihat
        $bob = User::factory()->create(['name' => 'Bob', 'email' => 'bob@example.com']);
        $bob->media()->attach(
            Media::whereIn('title', ['One Piece', 'Monster'])->pluck('id')->all()
        );

        // Akun creator, pemilik katalog awal
        $creator = User::factory()->create([
            'name' => 'Cici', 'email' => 'creator@example.com', 'role' => 'creator',
        ]);
        Media::query()->update(['creator_id' => $creator->id]);

        // Creator kedua, untuk menguji pembatasan kepemilikan konten
        User::factory()->create([
            'name' => 'Dina', 'email' => 'creator2@example.com', 'role' => 'creator',
        ]);
    }
}
