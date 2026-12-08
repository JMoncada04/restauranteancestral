@extends('layouts.app')
@section('title', 'Mis pedidos')
@section('content')
    <section class="carrito" aria-labelledby="titulo-pedidos">
        <header class="catalogo-intro"><h1 id="titulo-pedidos">Mis pedidos</h1></header>
        @if ($solicitudes->isEmpty())
            <x-ui.empty-state titulo="Aún no has enviado pedidos">
                <x-ui.button :href="route('catalogo.index')">Ver el menú</x-ui.button>
            </x-ui.empty-state>
        @else
            <div class="tabla-scroll">
                <table class="tabla">
                    <caption class="sr-only">Pedidos enviados</caption>
                    <thead><tr><th scope="col">Pedido</th><th scope="col">Fecha</th><th scope="col">Mesa</th><th scope="col">Total</th><th scope="col">Estado</th></tr></thead>
                    <tbody>
                        @foreach ($solicitudes as $s)
                            <tr>
                                <th scope="row"><a href="{{ route('pedidos.show', $s->id_solicitud) }}">N.º {{ $s->id_solicitud }}</a></th>
                                <td>{{ $s->creado_en?->format('d/m/Y H:i') }}</td>
                                <td>{{ $s->mesa }}</td>
                                <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($s->total)) }}</td>
                                <td><span class="estado estado-{{ $s->estado }}">{{ $s->etiqueta_estado }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $solicitudes->links() }}
        @endif
    </section>
@endsection
