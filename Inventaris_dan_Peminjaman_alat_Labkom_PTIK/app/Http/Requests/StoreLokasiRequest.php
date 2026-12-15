<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLokasiRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak membuat lokasi baru.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('lokasi.create') ?? false;
    }

    /**
     * Aturan validasi untuk menyimpan atau memperbarui data lokasi.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $lokasi = $this->route('lokasi');

        return [
            'lab' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lokasi', 'lab')->ignore($lokasi),
            ],
            'keterangan' => ['nullable', 'string', 'max:255'],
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
            'lab.max' => 'Nama lab maksimal :max karakter.',
            'keterangan.max' => 'Keterangan maksimal :max karakter.',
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
            'lab' => 'Nama lab',
            'keterangan' => 'Keterangan',
        ];
    }
}
