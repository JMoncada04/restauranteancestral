<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacturaSarDetalle extends Model
{
    protected $table = 'factura_sar_detalles';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;
    protected $guarded = [];
}
