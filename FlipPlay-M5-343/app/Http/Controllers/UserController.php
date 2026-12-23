<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class UserController extends Controller
{
    /** GET /api/users */
    public function index()
    {
        return UserResource::collection(
            User::withCount('media')->orderBy('id')->paginate(10)
        );
    }

    /** GET /api/users/{user} — pengguna beserta koleksinya */
    public function show(User $user)
    {
        $this->ensureSelf($user);

        $user->loadCount('media')->load('media');

        return new UserResource($user);
    }

    /** GET /api/users/{user}/collection — daftar media dalam koleksi pengguna */
    public function collection(User $user)
    {
        $this->ensureSelf($user);

        $media = $user->media()->orderBy('title')->get();

        return MediaResource::collection($media)->additional([
            'meta' => [
                'user' => $user->name,
                'total' => $media->count(),
            ],
        ]);
    }

    /** POST /api/users/{user}/collection  body: { "media_id": 1 } */
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $this->ensureSelf($user);

        $media = Media::findOrFail($request->validated('media_id'));

        $conflict = response()->json(['message' => 'Media sudah ada di koleksi'], 409);

        // Cek duplikat (409 Conflict)
        if ($user->media()->wherePivot('media_id', $media->id)->exists()) {
            return $conflict;
        }

        try {
            $user->media()->attach($media->id);
        } catch (UniqueConstraintViolationException) {
            // Pengaman jika dua request identik masuk bersamaan (unique index pivot)
            return $conflict;
        }

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi'])
            ->response()
            ->setStatusCode(201);
    }

    /** DELETE /api/users/{user}/collection/{media} */
    public function removeFromCollection(User $user, Media $media)
    {
        $this->ensureSelf($user);

        // detach() mengembalikan jumlah baris pivot yang terhapus
        if ($user->media()->detach($media->id) === 0) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }

    // Pengguna hanya boleh mengakses koleksinya sendiri
    private function ensureSelf(User $user): void
    {
        abort_unless($user->id === auth('api')->id(), 403, 'Akses ditolak');
    }
}
