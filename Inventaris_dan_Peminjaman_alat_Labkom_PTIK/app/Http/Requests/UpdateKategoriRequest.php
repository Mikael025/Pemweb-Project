<?php

namespace App\Http\Requests;

class UpdateKategoriRequest extends StoreKategoriRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui data kategori.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('kategori.edit') ?? false;
    }
}
