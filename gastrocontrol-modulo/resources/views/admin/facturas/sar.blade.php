<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factura {{ $factura->numero }}</title>
    <style>
        @page { size: letter; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font: 12px/1.35 Arial, Helvetica, sans-serif; color: #000; margin: 0; background: #eee; }
        .hoja { width: 8in; max-width: 100%; margin: 1rem auto; padding: 14mm 12mm; background: #fff; border: 1px solid #999; }
        .barra { max-width: 8in; margin: 1rem auto 0; display: flex; gap: .5rem; }
        .barra button, .barra a { padding: .5rem 1rem; font: inherit; border: 1px solid #555; background: #fff; color: #000; text-decoration: none; cursor: pointer; }
        .encabezado { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .encabezado h1 { font-size: 17px; margin: 0 0 2px; text-transform: uppercase; }
        .doc { text-align: right; }
        .doc .titulo { font-size: 22px; font-weight: 700; letter-spacing: .08em; }
        .doc .num { font-size: 15px; font-weight: 700; }
        .fiscal { display: grid; grid-template-columns: 1fr 1fr; gap: 2px 14px; margin-top: 8px; padding: 6px 8px; border: 1px solid #000; }
        .cliente { margin-top: 8px; padding: 6px 8px; border: 1px solid #000; display: grid; grid-template-columns: 1fr 1fr; gap: 2px 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 3px 6px; }
        th { background: #e8e8e8; text-align: left; }
        td.n, th.n { text-align: right; white-space: nowrap; }
        .totales { margin-left: auto; width: 55%; }
        .totales td:first-child { font-weight: 700; }
        .letras { margin-top: 8px; padding: 6px 8px; border: 1px solid #000; }
        .exonerado { margin-top: 8px; padding: 6px 8px; border: 1px solid #000; }
        .pie { margin-top: 12px; font-size: 11px; display: flex; justify-content: space-between; gap: 1rem; }
        .anulada { color: #a00; font-weight: 700; border: 2px solid #a00; padding: 4px 8px; display: inline-block; }
        @media print { body { background: #fff; } .hoja { border: 0; margin: 0; width: auto; padding: 0; } .barra { display: none; } }
    </style>
</head>
<body>
@php
    $m = fn ($v) => number_format((float) $v, 2, '.', ',');
@endphp
<div class="barra"><button type="button" onclick="window.print()">Imprimir</button><a href="{{ url()->previous() }}">Volver</a></div>
<div class="hoja">
    <div class="encabezado">
        <div>
            <h1>{{ $factura->emisor_nombre }}</h1>
            <div>R.T.N.: {{ $factura->emisor_rtn }}</div>
            <div>{{ $factura->emisor_direccion }}</div>
            @if ($factura->emisor_telefono)<div>Tel.: {{ $factura->emisor_telefono }}</div>@endif
            @if ($factura->emisor_correo)<div>Correo: {{ $factura->emisor_correo }}</div>@endif
        </div>
        <div class="doc">
            <div class="titulo">FACTURA</div>
            <div class="num">N.º {{ $factura->numero }}</div>
            @if ($factura->estado === 'anulada')<div class="anulada">ANULADA</div>@endif
        </div>
    </div>

    <div class="fiscal">
        <div style="grid-column: 1 / -1"><strong>CAI:</strong> {{ $factura->cai }}</div>
        <div><strong>Rango autorizado:</strong><br>{{ $factura->rango_autorizado }}</div>
        <div><strong>Fecha límite de emisión:</strong> {{ $factura->fecha_limite->format('d/m/Y') }}<br><strong>Fecha y hora de emisión:</strong> {{ $factura->fecha_emision->format('d/m/Y H:i') }}</div>
    </div>

    <div class="cliente">
        <div><strong>Cliente:</strong> {{ $factura->cliente_nombre }}</div>
        <div><strong>R.T.N.:</strong> {{ $factura->cliente_rtn ?: '—' }}</div>
        @if ($factura->mesa)<div><strong>Mesa:</strong> {{ $factura->mesa }}</div>@endif
    </div>

    <table>
        <thead><tr><th class="n">Cant.</th><th>Descripción</th><th class="n">Precio unitario</th><th class="n">Descuento</th><th class="n">Total</th></tr></thead>
        <tbody>
        @foreach ($factura->detalles as $d)
            <tr>
                <td class="n">{{ $d->cantidad }}</td>
                <td>{{ $d->descripcion }}</td>
                <td class="n">{{ $m($d->precio_unitario) }}</td>
                <td class="n">{{ $m($d->descuento) }}</td>
                <td class="n">{{ $m($d->total) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr><td>Descuentos y rebajas otorgados</td><td class="n">L {{ $m($factura->descuentos) }}</td></tr>
        <tr><td>Importe exonerado</td><td class="n">L {{ $m($factura->importe_exonerado) }}</td></tr>
        <tr><td>Importe exento</td><td class="n">L {{ $m($factura->importe_exento) }}</td></tr>
        <tr><td>Importe gravado 15%</td><td class="n">L {{ $m($factura->importe_gravado_15) }}</td></tr>
        <tr><td>Importe gravado 18%</td><td class="n">L {{ $m($factura->importe_gravado_18) }}</td></tr>
        <tr><td>I.S.V. 15%</td><td class="n">L {{ $m($factura->isv_15) }}</td></tr>
        <tr><td>I.S.V. 18%</td><td class="n">L {{ $m($factura->isv_18) }}</td></tr>
        <tr><td><strong>TOTAL A PAGAR</strong></td><td class="n"><strong>L {{ $m($factura->total) }}</strong></td></tr>
    </table>

    <div class="letras"><strong>Son:</strong> {{ $factura->total_letras }}</div>

    @if ($factura->orden_compra_exenta || $factura->constancia_exonerado || $factura->registro_sag)
        <div class="exonerado">
            <div><strong>N.º orden de compra exenta:</strong> {{ $factura->orden_compra_exenta ?: '—' }}</div>
            <div><strong>N.º constancia de registro de exonerado:</strong> {{ $factura->constancia_exonerado ?: '—' }}</div>
            <div><strong>N.º identificativo del registro de la SAG:</strong> {{ $factura->registro_sag ?: '—' }}</div>
        </div>
    @endif

    <div class="pie">
        <div>
            @if ($factura->imprenta_nombre)Impreso por: {{ $factura->imprenta_nombre }} · R.T.N. {{ $factura->imprenta_rtn }}@if ($factura->imprenta_fecha) · {{ $factura->imprenta_fecha->format('d/m/Y') }}@endif<br>@endif
            <strong>LA FACTURA ES BENEFICIO DE TODOS, EXÍJALA.</strong>
        </div>
        <div style="text-align:right">Original: Cliente<br>Copia: Emisor</div>
    </div>
</div>
</body>
</html>
