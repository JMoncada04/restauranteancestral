<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesas';
    protected $primaryKey = 'id_mesa';
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'id_mesa' => 'integer',
            'numero_mesa' => 'integer',
            'capacidad' => 'integer',
        ];
    }
}