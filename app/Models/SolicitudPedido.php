<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SolicitudPedido extends Model
{
    public const PENDIENTE = 'PorAprobar';
    public const APROBADA = 'Aceptada';
    public const RECHAZADA = 'Rechazada';
    public const CANCELADA = 'Cancelada';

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
        return [
            'creado_en' => 'datetime',
            'revisado_en' => 'datetime',
            'subtotal_referencial' => 'decimal:2',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(
            SolicitudDetalle::class,
            'id_solicitud',
            'id_solicitud'
        );
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(
            Cliente::class,
            'id_cliente',
            'id_cliente'
        );
    }

    public function mesaRegistro(): BelongsTo
    {
        return $this->belongsTo(
            Mesa::class,
            'id_mesa',
            'id_mesa'
        );
    }

    public function getEtiquetaEstadoAttribute(): string
    {
        return self::ETIQUETAS[$this->estado] ?? $this->estado;
    }

    public function getMesaAttribute()
    {
        return $this->mesaRegistro?->numero_mesa;
    }

    public function getTotalAttribute()
    {
        return $this->subtotal_referencial;
    }

    public function getResueltoEnAttribute()
    {
        return $this->revisado_en;
    }

    public function getIdComandaAttribute()
    {
        return $this->id_pedido;
    }

    public function getNotasAttribute()
    {
        return null;
    }
}