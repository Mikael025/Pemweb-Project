<?php

namespace App\Http\Requests;

class UpdateInventarisRequest extends StoreInventarisRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui data inventaris.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('inventaris.edit') ?? false;
    }
}
