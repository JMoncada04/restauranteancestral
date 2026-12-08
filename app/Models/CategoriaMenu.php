<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaMenu extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'id_categoria';
    public $timestamps = false;

    public function platillos(): HasMany
    {
        return $this->hasMany(
            Platillo::class,
            'id_categoria',
            'id_categoria'
        );
    }
}