<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Restaurante Ancestral</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip" href="#contenido">Saltar al contenido</a>
    <header class="masthead">
        <div class="wrap masthead-inner">
            <a class="brand" href="{{ route('home') }}">Restaurante Ancestral</a>
            <button id="menu-toggle" class="btn btn-secundaria" type="button" aria-expanded="false" aria-controls="menu-principal" hidden>Menú</button>
            <nav id="menu-principal" aria-label="Navegación principal">
                @includeIf('menu.cuentas')
                @includeIf('menu.catalogo')
                @includeIf('menu.solicitudes')
                @includeIf('menu.pagos')
            </nav>
        </div>
    </header>
    <main class="wrap" id="contenido" tabindex="-1">
        @foreach (['success' => 'exito', 'status' => 'exito', 'error' => 'error'] as $clave => $tipo)
            @if (session()->has($clave))
                <x-ui.alert :tipo="$tipo">{{ session($clave) }}</x-ui.alert>
            @endif
        @endforeach
        @if ($errors->any())
            <x-ui.alert tipo="error"><ul>@foreach ($errors->all() as $mensaje)<li>{{ $mensaje }}</li>@endforeach</ul></x-ui.alert>
        @endif
        @yield('content')
    </main>
    <footer><div class="wrap footer-inner"><span class="brand">Restaurante Ancestral</span><span>Portal de clientes</span></div></footer>
    @stack('scripts')
</body>
</html>
