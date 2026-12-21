<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventarisFoto extends Model
{
    protected $table = 'inventaris_fotos';

    protected $fillable = [
        'inventaris_id',
        'file_path',
        'caption',
    ];

    public function inventaris(): BelongsTo
    {
        return $this->belongsTo(inventaris::class, 'inventaris_id');
    }
}
