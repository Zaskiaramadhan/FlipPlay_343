<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * GET /api/media
     * Query opsional: ?search=judul &type=Anime|Manga|Light Novel
     *                 &sort=score|year|title &per_page=10
     */
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        // Eager loading: ambil relasi users sekaligus
        $query = Media::with('users')
            ->searchTitle($request->query('search'))
            ->ofType($request->query('type'));

        match ($request->query('sort')) {
            'score' => $query->orderByDesc('score'),
            'year' => $query->orderByDesc('year'),
            'title' => $query->orderBy('title'),
            default => $query->orderBy('id'),
        };

        return MediaResource::collection($query->paginate($perPage)->withQueryString());
    }

    /** GET /api/media/{media} — detail media beserta pengguna yang mengoleksinya */
    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    /** POST /api/media */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /** PATCH /api/media/{media} */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media->load('users'));
    }

    /** DELETE /api/media/{media} */
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
