<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FacturaSar extends Model
{
    protected $table = 'facturas_sar';
    protected $primaryKey = 'id_factura';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['fecha_emision' => 'datetime', 'fecha_limite' => 'date', 'imprenta_fecha' => 'date'];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FacturaSarDetalle::class, 'id_factura', 'id_factura');
    }
}
