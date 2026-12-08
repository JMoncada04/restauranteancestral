@extends('layouts.app')
@section('title', 'Mi pedido')
@section('content')
    <section class="carrito" aria-labelledby="titulo-carrito">
        <header class="catalogo-intro"><h1 id="titulo-carrito">Mi pedido</h1></header>

        @if ($lineas->isEmpty())
            <x-ui.empty-state titulo="Tu pedido está vacío">
                <p>Agrega platillos desde el menú para empezar.</p>
                <x-ui.button :href="route('catalogo.index')">Ver el menú</x-ui.button>
            </x-ui.empty-state>
        @else
            <div class="tabla-scroll">
                <table class="tabla">
                    <caption class="sr-only">Platillos de tu pedido</caption>
                    <thead>
                        <tr><th scope="col">Platillo</th><th scope="col">Precio</th><th scope="col">Cantidad y nota</th><th scope="col">Subtotal</th><th scope="col"><span class="sr-only">Quitar</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($lineas as $linea)
                            @php($id = $linea['platillo']->id_platillo)
                            <tr>
                                <th scope="row">{{ $linea['platillo']->nombre }}</th>
                                <td>{{ \App\Support\Dinero::formato($linea['platillo']->precio_centavos) }}</td>
                                <td>
                                    <form class="linea-form" method="POST" action="{{ route('carrito.actualizar', $id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="field">
                                            <label for="c-{{ $id }}">Cantidad de {{ $linea['platillo']->nombre }}</label>
                                            <input id="c-{{ $id }}" name="cantidad" type="number" min="1" max="{{ config('portal.max_cantidad') }}" value="{{ $linea['cantidad'] }}" inputmode="numeric">
                                        </div>
                                        <div class="field">
                                            <label for="n-{{ $id }}">Nota para cocina</label>
                                            <input id="n-{{ $id }}" name="nota" type="text" maxlength="160" value="{{ $linea['nota'] }}" placeholder="Sin cebolla, etc.">
                                        </div>
                                        <x-ui.button variante="secundaria" type="submit">Actualizar</x-ui.button>
                                    </form>
                                </td>
                                <td>{{ \App\Support\Dinero::formato($linea['subtotal']) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('carrito.quitar', $id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button variante="peligro" type="submit" aria-label="Quitar {{ $linea['platillo']->nombre }}">Quitar</x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th scope="row" colspan="3">Total</th><td colspan="2"><strong>{{ \App\Support\Dinero::formato($total) }}</strong></td></tr>
                    </tfoot>
                </table>
            </div>

            <div class="carrito-acciones">
                <x-ui.button variante="secundaria" :href="route('catalogo.index')">Seguir agregando</x-ui.button>
                <form method="POST" action="{{ route('carrito.vaciar') }}">
                    @csrf
                    @method('DELETE')
                    <x-ui.button variante="secundaria" type="submit">Vaciar pedido</x-ui.button>
                </form>
            </div>

            <x-ui.card class="envio">
                <h2>Enviar al restaurante</h2>
                @auth('cliente')
                    <form method="POST" action="{{ route('pedidos.store') }}">
                        @csrf
                        <input type="hidden" name="token_envio" value="{{ $token }}">
                        <x-ui.input name="mesa" label="Número de mesa" type="number" min="1" max="{{ config('portal.mesas') }}" inputmode="numeric" required />
                        <x-ui.input name="notas" label="Notas generales (opcional)" maxlength="255" />
                        <x-ui.button type="submit">Enviar pedido</x-ui.button>
                    </form>
                @else
                    <p>Inicia sesión para enviar tu pedido. Tus platillos se conservan.</p>
                    <x-ui.button :href="route('login')">Iniciar sesión</x-ui.button>
                    <x-ui.button variante="secundaria" :href="route('registro')">Registrarse</x-ui.button>
                @endauth
            </x-ui.card>
        @endif
    </section>
@endsection
