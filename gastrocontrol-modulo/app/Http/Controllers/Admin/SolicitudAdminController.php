<?php

namespace App\Http\Controllers\Admin;

use App\Events\SolicitudAprobada;
use App\Http\Controllers\Controller;
use App\Models\SolicitudPedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SolicitudAdminController extends Controller
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado', SolicitudPedido::PENDIENTE);
        $consulta = SolicitudPedido::with('cliente')->withCount('detalles')->orderBy('creado_en');

        if (array_key_exists($estado, SolicitudPedido::ETIQUETAS)) {
            $consulta->where('estado', $estado);
        } else {
            $estado = 'todas';
            $consulta->orderByDesc('id_solicitud');
        }

        return view('admin.solicitudes.index', [
            'solicitudes' => $consulta->paginate(20)->withQueryString(),
            'estado' => $estado,
            'pendientes' => SolicitudPedido::where('estado', SolicitudPedido::PENDIENTE)->count(),
        ]);
    }

    public function show(int $solicitud): View
    {
        return view('admin.solicitudes.show', [
            'solicitud' => SolicitudPedido::with(['detalles', 'cliente'])->findOrFail($solicitud),
            'factura' => \App\Models\FacturaSar::where('id_solicitud', $solicitud)->first(),
        ]);
    }

    public function aprobar(int $solicitud): RedirectResponse
    {
        // Cambio atómico: si otro empleado ya la atendió, no se pisa.
        $cambiadas = SolicitudPedido::where('id_solicitud', $solicitud)
            ->where('estado', SolicitudPedido::PENDIENTE)
            ->update(['estado' => SolicitudPedido::APROBADA, 'resuelto_en' => now()]);

        if (! $cambiadas) {
            return back()->with('error', 'La solicitud ya no está pendiente.');
        }

        SolicitudAprobada::dispatch(SolicitudPedido::with('detalles')->findOrFail($solicitud));

        return to_route('admin.solicitudes.show', $solicitud)->with('success', 'Solicitud aprobada.');
    }

    public function rechazar(Request $request, int $solicitud): RedirectResponse
    {
        $datos = $request->validate(['motivo_rechazo' => ['nullable', 'string', 'max:255']]);

        $cambiadas = SolicitudPedido::where('id_solicitud', $solicitud)
            ->where('estado', SolicitudPedido::PENDIENTE)
            ->update(['estado' => SolicitudPedido::RECHAZADA, 'resuelto_en' => now(), 'motivo_rechazo' => $datos['motivo_rechazo'] ?? null]);

        return to_route('admin.solicitudes.show', $solicitud)->with(
            $cambiadas ? 'success' : 'error',
            $cambiadas ? 'Solicitud rechazada.' : 'La solicitud ya no está pendiente.'
        );
    }
}
