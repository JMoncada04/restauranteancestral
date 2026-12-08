@extends('layouts.app')
@section('title', 'Pedido N.º '.$solicitud->id_solicitud)
@section('content')
    <section class="carrito" aria-labelledby="titulo-pedido">
        <header class="catalogo-intro">
            <h1 id="titulo-pedido">Pedido N.º {{ $solicitud->id_solicitud }}</h1>
            <p>Mesa {{ $solicitud->mesa }} · <span class="estado estado-{{ $solicitud->estado }}">{{ $solicitud->etiqueta_estado }}</span></p>
        </header>

        @if ($solicitud->estado === 'rechazada' && $solicitud->motivo_rechazo)
            <x-ui.alert tipo="advertencia">{{ $solicitud->motivo_rechazo }}</x-ui.alert>
        @endif

        <div class="tabla-scroll">
            <table class="tabla">
                <caption class="sr-only">Detalle del pedido</caption>
                <thead><tr><th scope="col">Platillo</th><th scope="col">Cantidad</th><th scope="col">Precio</th><th scope="col">Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($solicitud->detalles as $d)
                        <tr>
                            <th scope="row">{{ $d->nombre }}@if ($d->nota)<br><small>Nota: {{ $d->nota }}</small>@endif</th>
                            <td>{{ $d->cantidad }}</td>
                            <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($d->precio_unitario)) }}</td>
                            <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($d->subtotal)) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr><th scope="row" colspan="3">Total</th><td><strong>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($solicitud->total)) }}</strong></td></tr></tfoot>
            </table>
        </div>

        @if ($solicitud->notas)<p><strong>Notas:</strong> {{ $solicitud->notas }}</p>@endif

        <div class="carrito-acciones">
            <x-ui.button variante="secundaria" :href="route('pedidos.index')">Mis pedidos</x-ui.button>
            @if ($solicitud->estado === 'pendiente')
                <form method="POST" action="{{ route('pedidos.cancelar', $solicitud->id_solicitud) }}">
                    @csrf
                    @method('PATCH')
                    <x-ui.button variante="peligro" type="submit">Cancelar pedido</x-ui.button>
                </form>
            @endif
        </div>
    </section>
@endsection
