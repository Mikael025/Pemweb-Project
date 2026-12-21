<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class inventaris extends Model
{
    protected $table = 'inventaris';
    protected $fillable = [
            'category_id',
            'location_id',
            'code',
            'name',
            'brand_model',
            'purchase_year',
            'qty_baik',
            'qty_kurang_baik',
            'qty_rusak',
            'specific_location',
            'notes',
        ];

    public function category()
    {
        return $this->belongsTo(kategori::class, 'category_id');
    }

    public function location()
    {
        return $this->belongsTo(lokasi::class, 'location_id');
    }

    public function fotos()
    {
        return $this->hasMany(InventarisFoto::class, 'inventaris_id');
    }
}
