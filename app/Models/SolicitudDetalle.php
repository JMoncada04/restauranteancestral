<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudDetalle extends Model
{
    protected $table = 'solicitud_detalles';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;
    protected $guarded = [];
}
