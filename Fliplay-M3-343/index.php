<?php

declare(strict_types=1);

use App\Models\Anime;
use App\Models\Aura;
use App\Models\LightNovel;
use App\Models\Manga;
use App\Models\Media;
use App\Models\User;
use App\Services\Library;

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

function section(string $title): void
{
    echo PHP_EOL . str_repeat('=', 62) . PHP_EOL;
    echo $title . PHP_EOL;
    echo str_repeat('=', 62) . PHP_EOL;
}

function printList(array $items): void
{
    if (count($items) === 0) {
        echo '(tidak ada hasil)' . PHP_EOL;
        return;
    }

    foreach ($items as $media) {
        echo $media->getSummary() . PHP_EOL;
    }
}

section('1. Menambahkan media ke dalam library');

$library = new Library();

$library->registerAura(new Aura('High Energy', 'Aksi, petualangan, dan olahraga', ['Action', 'Adventure', 'Sports']));
$library->registerAura(new Aura('Melancholy', 'Drama, romansa, dan slice of life', ['Drama', 'Romance', 'Slice of Life']));
$library->registerAura(new Aura('Binge Mode', 'Panjang dan bikin lupa waktu', [], true));
$library->registerAura(new Aura('Mind Bender', 'Misteri, thriller, dan sci-fi', ['Mystery', 'Thriller', 'Psychological', 'Sci-Fi']));

$catalog = [
    new Anime('Attack on Titan', 2013, ['Action', 'Drama', 'Mystery'], 8.5, 87),
    new Anime('Frieren: Beyond Journey\'s End', 2023, ['Adventure', 'Drama', 'Fantasy'], 9.1, 28),
    new Anime('Death Note', 2006, ['Mystery', 'Psychological', 'Thriller'], 8.6, 37),
    new Anime('Haikyu!!', 2014, ['Sports', 'Comedy', 'Drama'], 8.5, 25),
    new Anime('Violet Evergarden', 2018, ['Drama', 'Fantasy', 'Slice of Life'], 8.5, 13),
    new Manga('One Piece', 1997, ['Action', 'Adventure', 'Comedy'], 9.2, 1100, 110),
    new Manga('Monster', 1994, ['Drama', 'Mystery', 'Psychological'], 9.0, 162, 18),
    new Manga('Oyasumi Punpun', 2007, ['Drama', 'Psychological', 'Slice of Life'], 8.9, 147, 13),
    new LightNovel('Sword Art Online', 2009, ['Action', 'Adventure', 'Sci-Fi'], 7.4, 27),
    new LightNovel('Spice and Wolf', 2006, ['Adventure', 'Fantasy', 'Romance'], 8.3, 22),
    new LightNovel('Kino no Tabi', 2000, ['Adventure', 'Sci-Fi'], 8.0, 5),
];

foreach ($catalog as $media) {
    $library->addMedia($media);
    echo "+ Ditambahkan: {$media->getTitle()} ({$media->getType()})" . PHP_EOL;
}

echo PHP_EOL . 'Total media di library: ' . $library->count() . PHP_EOL;

try {
    $catalog[0]->setScore(15.0);
} catch (InvalidArgumentException $e) {
    echo 'Validasi: ' . $e->getMessage() . PHP_EOL;
}

section('2. Daftar media yang tersedia');
printList($library->getAll());

echo PHP_EOL . 'Filter jenis "Manga":' . PHP_EOL;
printList($library->filterByType('Manga'));

echo PHP_EOL . 'Top 3 skor tertinggi:' . PHP_EOL;
printList($library->getTopRated(3));

section('3. Mencari media berdasarkan judul');

foreach (['attack', 'note', 'naruto'] as $keyword) {
    echo "Kata kunci \"{$keyword}\":" . PHP_EOL;
    printList($library->searchByTitle($keyword));
    echo PHP_EOL;
}

section('4. Informasi detail suatu media');

foreach (['frieren', 'one piece', 'sword art'] as $keyword) {
    $found = $library->searchByTitle($keyword)[0] ?? null;

    if ($found instanceof Media) {
        echo $found->getDetail() . PHP_EOL . PHP_EOL;
    }
}

section('5. Koleksi media milik pengguna');

$user = new User('Alice');
echo 'Pengguna: ' . $user->getName() . PHP_EOL . PHP_EOL;

$wishlist = ['frieren', 'death note', 'one piece', 'frieren'];

foreach ($wishlist as $keyword) {
    $media = $library->searchByTitle($keyword)[0] ?? null;

    if ($media === null) {
        continue;
    }

    $status = $user->addToCollection($media)
        ? 'ditambahkan ke koleksi'
        : 'sudah ada di koleksi (dilewati)';

    echo "{$media->getTitle()} -> {$status}" . PHP_EOL;
}

echo PHP_EOL . "Koleksi {$user->getName()} ({$user->countCollection()} judul):" . PHP_EOL;
printList($user->getCollection());

$toRemove = $library->searchByTitle('death note')[0];
$user->removeFromCollection($toRemove);

echo PHP_EOL . "Setelah menghapus \"{$toRemove->getTitle()}\" ({$user->countCollection()} judul):" . PHP_EOL;
printList($user->getCollection());

echo PHP_EOL . 'Simulasi selesai.' . PHP_EOL;