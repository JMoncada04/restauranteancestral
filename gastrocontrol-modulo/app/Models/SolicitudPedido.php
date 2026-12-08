<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SolicitudPedido extends Model
{
    public const PENDIENTE = 'pendiente';
    public const APROBADA = 'aprobada';
    public const RECHAZADA = 'rechazada';
    public const CANCELADA = 'cancelada';

    public const ETIQUETAS = [
        self::PENDIENTE => 'Esperando aprobación',
        self::APROBADA => 'Aprobado',
        self::RECHAZADA => 'Rechazado',
        self::CANCELADA => 'Cancelado',
    ];

    protected $table = 'solicitudes_pedido';
    protected $primaryKey = 'id_solicitud';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['creado_en' => 'datetime', 'resuelto_en' => 'datetime'];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(SolicitudDetalle::class, 'id_solicitud', 'id_solicitud');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function getEtiquetaEstadoAttribute(): string
    {
        return self::ETIQUETAS[$this->estado] ?? $this->estado;
    }
}
