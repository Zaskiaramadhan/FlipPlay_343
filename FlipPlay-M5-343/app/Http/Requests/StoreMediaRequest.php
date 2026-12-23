<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PATCH') || $this->isMethod('PUT');

        // POST: semua field wajib. PATCH: hanya divalidasi kalau dikirim.
        $presence = $isUpdate ? 'sometimes' : 'required';

        // Field panjang (episode/chapter/volume) wajib sesuai jenis media,
        // berlaku saat POST atau saat PATCH yang mengganti `type`.
        $strict = ! $isUpdate || $this->has('type');
        $type = $this->input('type');
        $needs = fn (array $types): string => ($strict && in_array($type, $types, true))
            ? 'required'
            : 'nullable';

        // Judul tidak boleh duplikat; saat PATCH abaikan data milik sendiri
        $title = Rule::unique('media', 'title');
        if ($isUpdate) {
            $title->ignore($this->route('media'));
        }

        return [
            'cover' => ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'title' => [$presence, 'string', 'max:255', $title],
            'type' => [$presence, 'string', Rule::in(Media::TYPES)],
            'year' => [$presence, 'integer', 'between:1900,' . ((int) date('Y') + 1)],
            'genres' => [$presence, 'array', 'min:1'],
            'genres.*' => ['string', 'max:50', 'distinct'],
            'score' => ['sometimes', 'numeric', 'between:0,10'],
            'episodes' => [$needs(['Anime']), 'integer', 'min:1'],
            'chapters' => [$needs(['Manga']), 'integer', 'min:1'],
            'volumes' => [$needs(['Manga', 'Light Novel']), 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image' => 'Cover harus berupa gambar',
            'cover.mimes' => 'Cover harus jpg, jpeg, png, atau webp',
            'cover.max' => 'Ukuran cover maksimal 2 MB',
            'title.required' => 'Judul media wajib diisi',
            'title.string' => 'Judul media harus berupa teks',
            'title.unique' => 'Judul media sudah terdaftar',
            'type.required' => 'Jenis media wajib diisi',
            'type.in' => 'Jenis media harus salah satu dari: ' . implode(', ', Media::TYPES),
            'year.required' => 'Tahun rilis wajib diisi',
            'year.between' => 'Tahun rilis tidak valid',
            'genres.required' => 'Genre wajib diisi minimal satu',
            'genres.min' => 'Genre wajib diisi minimal satu',
            'score.between' => 'Skor harus di antara 0 dan 10',
            'episodes.required' => 'Jumlah episode wajib diisi untuk jenis Anime',
            'chapters.required' => 'Jumlah chapter wajib diisi untuk jenis Manga',
            'volumes.required' => 'Jumlah volume wajib diisi untuk jenis Manga dan Light Novel',
        ];
    }
}
