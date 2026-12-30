<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /** Katalog yang sama dengan index.php di Modul 3 */
    public function run(): void
    {
        $catalog = [
            ['title' => 'Attack on Titan', 'type' => 'Anime', 'year' => 2013, 'genres' => ['Action', 'Drama', 'Mystery'], 'score' => 8.5, 'episodes' => 87],
            ['title' => 'Frieren: Beyond Journey\'s End', 'type' => 'Anime', 'year' => 2023, 'genres' => ['Adventure', 'Drama', 'Fantasy'], 'score' => 9.1, 'episodes' => 28],
            ['title' => 'Death Note', 'type' => 'Anime', 'year' => 2006, 'genres' => ['Mystery', 'Psychological', 'Thriller'], 'score' => 8.6, 'episodes' => 37],
            ['title' => 'Haikyu!!', 'type' => 'Anime', 'year' => 2014, 'genres' => ['Sports', 'Comedy', 'Drama'], 'score' => 8.5, 'episodes' => 25],
            ['title' => 'Violet Evergarden', 'type' => 'Anime', 'year' => 2018, 'genres' => ['Drama', 'Fantasy', 'Slice of Life'], 'score' => 8.5, 'episodes' => 13],
            ['title' => 'One Piece', 'type' => 'Manga', 'year' => 1997, 'genres' => ['Action', 'Adventure', 'Comedy'], 'score' => 9.2, 'chapters' => 1100, 'volumes' => 110],
            ['title' => 'Monster', 'type' => 'Manga', 'year' => 1994, 'genres' => ['Drama', 'Mystery', 'Psychological'], 'score' => 9.0, 'chapters' => 162, 'volumes' => 18],
            ['title' => 'Oyasumi Punpun', 'type' => 'Manga', 'year' => 2007, 'genres' => ['Drama', 'Psychological', 'Slice of Life'], 'score' => 8.9, 'chapters' => 147, 'volumes' => 13],
            ['title' => 'Sword Art Online', 'type' => 'Light Novel', 'year' => 2009, 'genres' => ['Action', 'Adventure', 'Sci-Fi'], 'score' => 7.4, 'volumes' => 27],
            ['title' => 'Spice and Wolf', 'type' => 'Light Novel', 'year' => 2006, 'genres' => ['Adventure', 'Fantasy', 'Romance'], 'score' => 8.3, 'volumes' => 22],
            ['title' => 'Kino no Tabi', 'type' => 'Light Novel', 'year' => 2000, 'genres' => ['Adventure', 'Sci-Fi'], 'score' => 8.0, 'volumes' => 5],
        ];

        foreach ($catalog as $item) {
            Media::create($item);
        }
    }
}
