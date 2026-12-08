<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lokasi extends Model
{
    protected $table = 'lokasi';
    protected $fillable = ['lab','keterangan'];

    public function inventories()
    {
        return $this->hasMany(inventaris::class, 'location_id');
    }
}
