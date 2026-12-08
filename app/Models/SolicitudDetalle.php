<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudDetalle extends Model
{
    protected $table = 'detalle_solicitud';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(
            SolicitudPedido::class,
            'id_solicitud',
            'id_solicitud'
        );
    }

    public function platillo(): BelongsTo
    {
        return $this->belongsTo(
            Platillo::class,
            'id_platillo',
            'id_platillo'
        );
    }

    public function getNombreAttribute(): string
    {
        return $this->platillo?->nombre ?? 'Platillo no disponible';
    }

    public function getSubtotalAttribute(): float
    {
        return round(
            (float) $this->precio_unitario * $this->cantidad,
            2
        );
    }

    public function getNotaAttribute()
    {
        return null;
    }
}