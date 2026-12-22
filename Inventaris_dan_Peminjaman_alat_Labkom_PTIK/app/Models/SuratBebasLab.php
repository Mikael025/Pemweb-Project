<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratBebasLab extends Model
{
    protected $table = 'surat_bebas_lab';

    protected $fillable = [
        'nomor_surat',
        'nama',
        'nim',
        'alamat',
        'diterbitkan_oleh',
        'tanggal_terbit',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
        ];
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh');
    }
}
