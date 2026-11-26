<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = ['name', 'description'];

    public function inventories()
    {
        return $this->hasMany(inventaris::class, 'category_id');
    }
}
