<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanReturn extends Model
{
    protected $table = 'peminjaman_returns';

    protected $fillable = [
        'peminjaman_id',
        'peminjaman_detail_id',
        'inventaris_id',
        'jumlah_dikembalikan',
        'kondisi_terima',
        'catatan',
        'diterima_oleh',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function detail(): BelongsTo
    {
        return $this->belongsTo(PeminjamanDetail::class, 'peminjaman_detail_id');
    }

    public function inventaris(): BelongsTo
    {
        return $this->belongsTo(inventaris::class, 'inventaris_id');
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }
}
