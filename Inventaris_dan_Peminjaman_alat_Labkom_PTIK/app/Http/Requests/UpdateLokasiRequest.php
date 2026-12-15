<?php

namespace App\Http\Requests;

class UpdateLokasiRequest extends StoreLokasiRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui data lokasi.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('lokasi.edit') ?? false;
    }
}
