<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacturaSar;
use App\Models\SolicitudPedido;
use App\Services\FacturaSarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class FacturaSarController extends Controller
{
    public function emitir(Request $request, FacturaSarService $servicio, int $solicitud): RedirectResponse
    {
        $datos = $request->validate([
            'cliente_nombre' => ['nullable', 'string', 'max:150'],
            'cliente_rtn' => ['nullable', 'string', 'regex:/^[0-9\-\s]{0,20}$/'],
            'exonerado' => ['nullable', 'boolean'],
            'orden_compra_exenta' => ['nullable', 'string', 'max:40', 'required_if:exonerado,1'],
            'constancia_exonerado' => ['nullable', 'string', 'max:40', 'required_if:exonerado,1'],
            'registro_sag' => ['nullable', 'string', 'max:40'],
        ]);
        $datos['exonerado'] = $request->boolean('exonerado');

        try {
            $factura = $servicio->emitirDesdeSolicitud(SolicitudPedido::with('detalles', 'cliente')->findOrFail($solicitud), $datos);
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return to_route('admin.facturas.show', $factura->id_factura)->with('success', 'Factura '.$factura->numero.' emitida.');
    }

    public function show(int $factura): View
    {
        return view('admin.facturas.sar', ['factura' => FacturaSar::with('detalles')->findOrFail($factura)]);
    }
}
