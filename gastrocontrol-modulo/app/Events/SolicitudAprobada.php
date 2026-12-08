<?php

namespace App\Events;

use App\Models\SolicitudPedido;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Se dispara al aprobar una solicitud del portal. Registra un listener para
 * crear la comanda en las tablas propias de GastroControl (ver README).
 * Si el listener devuelve el id de la comanda, guárdalo en solicitudes_pedido.id_comanda.
 */
class SolicitudAprobada
{
    use Dispatchable;

    public function __construct(public SolicitudPedido $solicitud)
    {
    }
}
