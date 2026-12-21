<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanDetail extends Model
{
    protected $table = 'peminjaman_details';

    protected $fillable = [
        'peminjaman_id',
        'inventaris_id',
        'jumlah',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function inventaris(): BelongsTo
    {
        return $this->belongsTo(inventaris::class, 'inventaris_id');
    }
}
