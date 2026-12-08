@php($enCarrito = (int) collect(session('carrito', []))->sum('cantidad'))
@auth('cliente')
    <a class="nav-link" href="{{ route('pedidos.index') }}" @if (request()->routeIs('pedidos.*')) aria-current="page" @endif>Mis pedidos</a>
@endauth
<a class="nav-link" href="{{ route('carrito.index') }}" @if (request()->routeIs('carrito.*')) aria-current="page" @endif>
    Mi pedido
    @if ($enCarrito > 0)<span class="badge" aria-label="{{ $enCarrito }} {{ $enCarrito === 1 ? 'platillo' : 'platillos' }} en tu pedido">{{ $enCarrito }}</span>@endif
</a>
