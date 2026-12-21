<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInventarisRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak membuat data inventaris.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('inventaris.create') ?? false;
    }

    /**
     * Aturan validasi untuk menyimpan atau memperbarui data inventaris.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $inventaris = $this->route('inventari');

        return [
            'category_id' => ['required', 'integer', 'exists:kategori,id'],
            'location_id' => ['required', 'integer', 'exists:lokasi,id'],
            'code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('inventaris', 'code')->ignore($inventaris),
            ],
            'name' => ['required', 'string', 'max:255'],
            'brand_model' => ['nullable', 'string', 'max:255'],
            'purchase_year' => ['nullable', 'integer', 'digits:4', 'min:1990', 'max:' . date('Y')],
            'qty_baik' => ['required', 'integer', 'min:0'],
            'qty_kurang_baik' => ['required', 'integer', 'min:0'],
            'qty_rusak' => ['required', 'integer', 'min:0'],
            'specific_location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'fotos.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Validasi tambahan setelah aturan dasar: total jumlah barang minimal 1 unit.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $total = (int) $this->input('qty_baik', 0)
                    + (int) $this->input('qty_kurang_baik', 0)
                    + (int) $this->input('qty_rusak', 0);

                if ($total < 1) {
                    $validator->errors()->add(
                        'qty_baik',
                        'Minimal harus ada 1 unit barang (Baik, Kurang Baik, atau Rusak).'
                    );
                }
            },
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
            'integer' => ':attribute harus berupa bilangan bulat.',
            'string' => ':attribute harus berupa teks.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'unique' => ':attribute sudah digunakan oleh barang lain.',
            'digits' => ':attribute harus terdiri dari :digits digit.',
            'min' => ':attribute minimal bernilai :min.',
            'max' => ':attribute maksimal bernilai :max.',
            'code.max' => 'Kode barang maksimal :max karakter.',
            'name.max' => 'Nama barang maksimal :max karakter.',
            'brand_model.max' => 'Merek/model maksimal :max karakter.',
            'specific_location.max' => 'Lokasi spesifik maksimal :max karakter.',
            'notes.max' => 'Catatan maksimal :max karakter.',
            'purchase_year.digits' => 'Tahun pembelian harus berupa :digits digit tahun.',
            'purchase_year.min' => 'Tahun pembelian minimal tahun :min.',
            'purchase_year.max' => 'Tahun pembelian tidak boleh melebihi tahun sekarang (:max).',
            'fotos.*.image' => 'File foto harus berupa gambar.',
            'fotos.*.mimes' => 'Format foto harus berupa jpeg, png, jpg, atau webp.',
            'fotos.*.max' => 'Ukuran foto maksimal 2MB.',
            'captions.*.max' => 'Keterangan foto maksimal :max karakter.',
        ];
    }

    /**
     * Label nama atribut agar pesan error mudah dipahami pengguna.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'Kategori',
            'location_id' => 'Lokasi (Lab)',
            'code' => 'Kode barang',
            'name' => 'Nama barang',
            'brand_model' => 'Merek/model',
            'purchase_year' => 'Tahun pembelian',
            'qty_baik' => 'Jumlah baik',
            'qty_kurang_baik' => 'Jumlah kurang baik',
            'qty_rusak' => 'Jumlah rusak',
            'specific_location' => 'Lokasi spesifik',
            'notes' => 'Catatan',
            'fotos.*' => 'Foto barang',
            'captions.*' => 'Keterangan foto',
        ];
    }
}
