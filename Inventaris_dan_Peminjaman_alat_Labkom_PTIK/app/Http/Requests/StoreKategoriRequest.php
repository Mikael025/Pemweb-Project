<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKategoriRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak membuat kategori baru.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('kategori.create') ?? false;
    }

    /**
     * Aturan validasi untuk menyimpan atau memperbarui data kategori.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $kategori = $this->route('kategori');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategori', 'name')->ignore($kategori),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan error validasi kustom dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'unique' => ':attribute sudah terdaftar.',
            'name.max' => 'Nama kategori maksimal :max karakter.',
            'description.max' => 'Deskripsi maksimal :max karakter.',
        ];
    }

    /**
     * Label nama atribut yang ramah pengguna.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama kategori',
            'description' => 'Deskripsi',
        ];
    }
}
