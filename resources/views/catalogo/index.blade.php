@extends('layouts.app')
@section('title', 'Menú')
@section('content')
    <section class="catalogo" aria-labelledby="titulo-menu">
        <header class="catalogo-intro">
            <h1 id="titulo-menu">Nuestro menú</h1>
            <p>Elige tus platillos y arma tu pedido. El personal lo aprobará antes de llevarlo a cocina.</p>
        </header>

        <form class="filtros" method="GET" action="{{ route('catalogo.index') }}" role="search" aria-label="Filtrar el menú">
            <div class="field">
                <label for="q">Buscar platillo</label>
                <input id="q" name="q" type="search" maxlength="60" value="{{ $filtros['q'] ?? '' }}" placeholder="Ej. baleada">
            </div>
            <div class="field">
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria }}" @selected((int) ($filtros['categoria'] ?? 0) === (int) $categoria->id_categoria)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="max_precio">Precio máximo (L)</label>
                <input id="max_precio" name="max_precio" type="number" min="0" step="1" inputmode="numeric" value="{{ $filtros['max_precio'] ?? '' }}">
            </div>
            <div class="field">
                <label for="orden">Ordenar por</label>
                <select id="orden" name="orden">
                    @foreach (['nombre' => 'Nombre', 'precio_asc' => 'Precio: menor a mayor', 'precio_desc' => 'Precio: mayor a menor'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(($filtros['orden'] ?? 'nombre') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filtros-acciones">
                <x-ui.button type="submit">Filtrar</x-ui.button>
                @if (collect($filtros)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty())
                    <x-ui.button variante="secundaria" :href="route('catalogo.index')">Quitar filtros</x-ui.button>
                @endif
            </div>
        </form>

        <p class="resultados" role="status">{{ $platillos->total() }} {{ $platillos->total() === 1 ? 'platillo' : 'platillos' }}</p>

        @if ($platillos->isEmpty())
            <x-ui.empty-state titulo="No encontramos platillos">
                <p>Prueba con otra búsqueda o quita los filtros.</p>
            </x-ui.empty-state>
        @else
            <ul class="platillos" role="list">
                @foreach ($platillos as $platillo)
                    <li class="platillo">
                        <div class="platillo-foto" @if ($platillo->imagen) style="background-image:url('{{ asset('storage/'.ltrim($platillo->imagen, '/')) }}')" @endif role="img" aria-label="{{ $platillo->imagen ? 'Foto de '.$platillo->nombre : 'Sin foto' }}"></div>
                        <div class="platillo-cuerpo">
                            <p class="platillo-categoria">{{ $platillo->categoria?->nombre }}</p>
                            <h2>{{ $platillo->nombre }}</h2>
                            @if ($platillo->descripcion)<p class="platillo-desc">{{ $platillo->descripcion }}</p>@endif
                            <p class="platillo-precio">{{ \App\Support\Dinero::formato($platillo->precio_centavos) }}</p>
                            <form class="platillo-form" method="POST" action="{{ route('carrito.agregar') }}">
                                @csrf
                                <input type="hidden" name="id_platillo" value="{{ $platillo->id_platillo }}">
                                <div class="field">
                                    <label for="cant-{{ $platillo->id_platillo }}">Cantidad</label>
                                    <input id="cant-{{ $platillo->id_platillo }}" name="cantidad" type="number" min="1" max="{{ config('portal.max_cantidad') }}" value="1" inputmode="numeric">
                                </div>
                                <x-ui.button type="submit">Agregar</x-ui.button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            {{ $platillos->links() }}
        @endif
    </section>
@endsection
