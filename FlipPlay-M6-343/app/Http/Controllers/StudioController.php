<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

// Creator Studio: creator hanya mengelola konten miliknya sendiri
class StudioController extends Controller
{
   public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 20), 1), 20);

        return MediaResource::collection(
            Media::where('creator_id', $request->user()->id)
                ->orderByDesc('id')
                ->paginate($perPage)
        );
    }

    public function show(Media $media)
    {
        $this->ensureOwner($media);

        return new MediaResource($media);
    }

    public function store(StoreMediaRequest $request)
    {
        $media = new Media(Arr::except($request->validated(), 'cover'));
        $media->creator_id = $request->user()->id;

        if ($request->hasFile('cover')) {
            $media->cover_path = $request->file('cover')->store('covers', 'public');
        }

        $media->save();

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    public function update(StoreMediaRequest $request, Media $media)
    {
        $this->ensureOwner($media);

        $data = Arr::except($request->validated(), 'cover');
        $oldCover = $media->cover_path;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $media->update($data);

        if (isset($data['cover_path']) && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return new MediaResource($media);
    }

    public function destroy(Media $media)
    {
        $this->ensureOwner($media);

        $cover = $media->cover_path;
        $media->delete();

        if ($cover) {
            Storage::disk('public')->delete($cover);
        }

        return response()->json(['message' => 'Media berhasil dihapus']);
    }

    private function ensureOwner(Media $media): void
    {
        abort_unless($media->creator_id === auth('api')->id(), 403, 'Konten ini bukan milik Anda');
    }
}
