@extends('admin.layout')
@section('title', 'Solicitud '.$solicitud->id_solicitud)
@section('content')
    <p><a href="{{ route('admin.solicitudes.index') }}">← Solicitudes</a></p>
    <h1>Solicitud N.º {{ $solicitud->id_solicitud }} · Mesa {{ $solicitud->mesa }}</h1>
    <p>Cliente: {{ $solicitud->cliente?->nombre_completo }} · Tel. {{ $solicitud->cliente?->telefono ?: '—' }} · <span class="estado">{{ $solicitud->etiqueta_estado }}</span></p>
    @if ($solicitud->notas)<p><strong>Notas:</strong> {{ $solicitud->notas }}</p>@endif
    @if ($solicitud->motivo_rechazo)<p><strong>Motivo del rechazo:</strong> {{ $solicitud->motivo_rechazo }}</p>@endif

    <table>
        <thead><tr><th>Platillo</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr></thead>
        <tbody>
        @foreach ($solicitud->detalles as $d)
            <tr>
                <td>{{ $d->nombre }}@if ($d->nota)<br><small>Nota: {{ $d->nota }}</small>@endif</td>
                <td>{{ $d->cantidad }}</td>
                <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($d->precio_unitario)) }}</td>
                <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($d->subtotal)) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot><tr><th colspan="3">Total</th><th>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($solicitud->total)) }}</th></tr></tfoot>
    </table>

    @if ($solicitud->estado === 'pendiente')
        <div class="acciones">
            <form method="POST" action="{{ route('admin.solicitudes.aprobar', $solicitud->id_solicitud) }}">@csrf<button class="btn btn-p" type="submit">Aprobar y enviar a cocina</button></form>
            <form method="POST" action="{{ route('admin.solicitudes.rechazar', $solicitud->id_solicitud) }}" class="acciones" style="margin:0">
                @csrf
                <label>Motivo (opcional)<input name="motivo_rechazo" maxlength="255"></label>
                <button class="btn btn-d" type="submit">Rechazar</button>
            </form>
        </div>
    @endif

    @if ($solicitud->estado === 'aprobada')
        <h2>Factura</h2>
        @if ($factura)
            <p>Factura {{ $factura->numero }} · <a class="btn" href="{{ route('admin.facturas.show', $factura->id_factura) }}">Ver / imprimir</a></p>
        @else
            <form method="POST" action="{{ route('admin.facturas.emitir', $solicitud->id_solicitud) }}" class="acciones">
                @csrf
                <label>Nombre del cliente<input name="cliente_nombre" maxlength="150" value="{{ old('cliente_nombre', $solicitud->cliente?->nombre_completo) }}"></label>
                <label>RTN (vacío = Consumidor Final)<input name="cliente_rtn" maxlength="20" inputmode="numeric" value="{{ old('cliente_rtn', $solicitud->cliente?->dni_rtn) }}"></label>
                <label style="display:flex;gap:.4rem;align-items:center"><input type="checkbox" name="exonerado" value="1" @checked(old('exonerado'))> Compra exonerada</label>
                <label>N.º orden de compra exenta<input name="orden_compra_exenta" maxlength="40" value="{{ old('orden_compra_exenta') }}"></label>
                <label>N.º constancia de registro de exonerado<input name="constancia_exonerado" maxlength="40" value="{{ old('constancia_exonerado') }}"></label>
                <label>N.º registro SAG<input name="registro_sag" maxlength="40" value="{{ old('registro_sag') }}"></label>
                <button class="btn btn-p" type="submit">Emitir factura</button>
            </form>
        @endif
    @endif
@endsection
