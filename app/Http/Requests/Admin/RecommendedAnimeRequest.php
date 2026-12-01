<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecommendedAnimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            // Checkbox: "1" atau "0" diubah menjadi true/false
            'is_active'   => $this->boolean('is_active'),
            'category_id' => $this->filled('category_id') ? $this->input('category_id') : null,
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('recommended')?->id;

        return [
            'kitsu_anime_id' => ['required', 'integer', 'min:1', Rule::unique('recommended_animes', 'kitsu_anime_id')->ignore($id)],
            'title'          => ['required', 'string', 'max:150'],
            'poster_url'     => ['nullable', 'url:http,https', 'max:500'],
            'note'           => ['nullable', 'string', 'max:500'],
            'category_id'    => ['nullable', 'integer', 'exists:categories,id'],
            'is_active'      => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kitsu_anime_id.required' => 'ID Kitsu wajib diisi. Cari anime di kolom pencarian, atau isi manual.',
            'kitsu_anime_id.integer'  => 'ID Kitsu harus berupa angka.',
            'kitsu_anime_id.min'      => 'ID Kitsu tidak valid.',
            'kitsu_anime_id.unique'   => 'Anime ini sudah ada di daftar rekomendasi.',
            'title.required'          => 'Judul wajib diisi.',
            'title.max'               => 'Judul maksimal 150 karakter.',
            'poster_url.url'          => 'URL poster harus diawali http:// atau https://.',
            'poster_url.max'          => 'URL poster terlalu panjang.',
            'note.max'                => 'Catatan maksimal 500 karakter.',
            'category_id.exists'      => 'Kategori yang dipilih tidak ditemukan.',
        ];
    }
}
