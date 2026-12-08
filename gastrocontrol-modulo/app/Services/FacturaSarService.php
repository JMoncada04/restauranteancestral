<?php

namespace App\Services;

use App\Models\ConfigFiscalSar;
use App\Models\FacturaSar;
use App\Models\Platillo;
use App\Models\SolicitudPedido;
use App\Support\CalculoSar;
use App\Support\Dinero;
use App\Support\NumeroLetras;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FacturaSarService
{
    /**
     * Emite la factura de una solicitud aprobada.
     *
     * @param  array{cliente_nombre?:?string, cliente_rtn?:?string, exonerado?:bool, orden_compra_exenta?:?string, constancia_exonerado?:?string, registro_sag?:?string}  $datos
     */
    public function emitirDesdeSolicitud(SolicitudPedido $solicitud, array $datos = []): FacturaSar
    {
        if ($solicitud->estado !== SolicitudPedido::APROBADA) {
            throw new RuntimeException('Solo se factura una solicitud aprobada.');
        }
        if (FacturaSar::where('id_solicitud', $solicitud->id_solicitud)->exists()) {
            throw new RuntimeException('Esta solicitud ya tiene factura.');
        }

        $solicitud->loadMissing('detalles', 'cliente');
        $tasas = Platillo::whereIn('id_platillo', $solicitud->detalles->pluck('id_platillo'))->pluck('tasa_isv', 'id_platillo');

        $lineas = $solicitud->detalles->map(fn ($d) => [
            'descripcion' => $d->nombre,
            'cantidad' => (int) $d->cantidad,
            'precio' => Dinero::centavos($d->precio_unitario),
            'descuento' => 0,
            'total' => Dinero::centavos($d->subtotal),
            'tasa' => (int) round((float) ($tasas[$d->id_platillo] ?? 15)),
        ])->all();

        $cliente = $solicitud->cliente;
        $datos['cliente_nombre'] = $datos['cliente_nombre'] ?? $cliente?->nombre_completo;
        $datos['cliente_rtn'] = $datos['cliente_rtn'] ?? $cliente?->dni_rtn;

        return $this->emitir($lineas, $datos, $solicitud);
    }

    /**
     * @param  array<int, array{descripcion:string, cantidad:int, precio:int, descuento:int, total:int, tasa:int}>  $lineas  importes en centavos
     */
    public function emitir(array $lineas, array $datos = [], ?SolicitudPedido $solicitud = null): FacturaSar
    {
        if ($lineas === []) {
            throw new RuntimeException('La factura no tiene líneas.');
        }

        return DB::transaction(function () use ($lineas, $datos, $solicitud) {
            $config = ConfigFiscalSar::where('activo', 1)->lockForUpdate()->first();
            if (! $config) {
                throw new RuntimeException('No hay una configuración fiscal SAR activa.');
            }
            if (now()->startOfDay()->gt($config->fecha_limite)) {
                throw new RuntimeException('La fecha límite de emisión del CAI venció el '.$config->fecha_limite->format('d/m/Y').'.');
            }

            $siguiente = $config->correlativo_actual + 1;
            if ($siguiente > $config->rango_final) {
                throw new RuntimeException('Se agotó el rango autorizado por el SAR.');
            }

            $exonerado = (bool) ($datos['exonerado'] ?? false);
            $d = CalculoSar::desglosar(
                array_map(fn ($l) => ['total' => $l['total'], 'tasa' => $l['tasa']], $lineas),
                (bool) config('facturacion.precios_incluyen_isv', true),
                $exonerado,
            );
            $descuentos = (int) array_sum(array_column($lineas, 'descuento'));

            $pref = sprintf('%s-%s-%s-', $config->establecimiento, $config->punto_emision, $config->tipo_documento);
            $numero = $pref.sprintf('%08d', $siguiente);
            $rango = $pref.sprintf('%08d', $config->rango_inicial).' al '.$pref.sprintf('%08d', $config->rango_final);
            $rtnCliente = isset($datos['cliente_rtn']) ? preg_replace('/\D/', '', (string) $datos['cliente_rtn']) : null;

            $factura = FacturaSar::create([
                'id_solicitud' => $solicitud?->id_solicitud,
                'numero' => $numero,
                'cai' => $config->cai,
                'rango_autorizado' => $rango,
                'fecha_limite' => $config->fecha_limite,
                'fecha_emision' => now(),
                'emisor_nombre' => $config->emisor_nombre,
                'emisor_rtn' => $config->emisor_rtn,
                'emisor_direccion' => $config->emisor_direccion,
                'emisor_telefono' => $config->emisor_telefono,
                'emisor_correo' => $config->emisor_correo,
                'imprenta_nombre' => $config->imprenta_nombre,
                'imprenta_rtn' => $config->imprenta_rtn,
                'imprenta_fecha' => $config->imprenta_fecha,
                'cliente_nombre' => ($datos['cliente_nombre'] ?? '') !== '' ? $datos['cliente_nombre'] : 'Consumidor Final',
                'cliente_rtn' => $rtnCliente !== '' ? $rtnCliente : null,
                'mesa' => $solicitud?->mesa,
                'descuentos' => $descuentos / 100,
                'importe_exonerado' => $d['exonerado'] / 100,
                'importe_exento' => $d['exento'] / 100,
                'importe_gravado_15' => $d['gravado_15'] / 100,
                'importe_gravado_18' => $d['gravado_18'] / 100,
                'isv_15' => $d['isv_15'] / 100,
                'isv_18' => $d['isv_18'] / 100,
                'total' => $d['total'] / 100,
                'total_letras' => NumeroLetras::lempiras($d['total']),
                'orden_compra_exenta' => $exonerado ? ($datos['orden_compra_exenta'] ?? null) : null,
                'constancia_exonerado' => $exonerado ? ($datos['constancia_exonerado'] ?? null) : null,
                'registro_sag' => $exonerado ? ($datos['registro_sag'] ?? null) : null,
            ]);

            $factura->detalles()->createMany(array_map(fn ($l) => [
                'descripcion' => $l['descripcion'],
                'cantidad' => $l['cantidad'],
                'precio_unitario' => $l['precio'] / 100,
                'descuento' => $l['descuento'] / 100,
                'total' => $l['total'] / 100,
                'tasa_isv' => $l['tasa'],
            ], $lineas));

            $config->update(['correlativo_actual' => $siguiente]);

            return $factura;
        });
    }
}
