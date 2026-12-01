<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hak akses sudah dicek oleh middleware route (role + permission).
        return true;
    }

    /** Slug dibuat otomatis dari nama sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name'));

        $this->merge([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);
    }

    public function rules(): array
    {
        // Saat edit, abaikan data kategori itu sendiri pada pengecekan unik.
        $id = $this->route('category')?->id;

        return [
            'name'        => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($id)],
            'slug'        => ['required', 'string', 'max:80', Rule::unique('categories', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Nama kategori wajib diisi.',
            'name.max'           => 'Nama kategori maksimal 60 karakter.',
            'name.unique'        => 'Nama kategori sudah dipakai.',
            'slug.required'      => 'Nama kategori harus mengandung huruf atau angka.',
            'slug.unique'        => 'Nama kategori terlalu mirip dengan kategori lain.',
            'description.max'    => 'Deskripsi maksimal 255 karakter.',
        ];
    }
}
