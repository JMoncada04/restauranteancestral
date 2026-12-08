<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · GastroControl</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; color: #3d4144; background: #faf8f3; }
        header { background: #542e20; color: #fff; padding: .9rem 1.5rem; display: flex; gap: 1.5rem; align-items: center; }
        header a { color: #fff; }
        main { max-width: 64rem; margin: 1.5rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: .6rem .8rem; border-bottom: 1px solid #d9d1c4; text-align: left; }
        .btn { display: inline-block; padding: .5rem 1rem; border: 1px solid #82796d; border-radius: .3rem; background: #fff; color: inherit; cursor: pointer; font: inherit; text-decoration: none; }
        .btn-p { background: #b35e39; border-color: #b35e39; color: #fff; }
        .btn-d { background: #a01942; border-color: #a01942; color: #fff; }
        .msg { padding: .7rem 1rem; margin: 1rem 0; background: #fff; border-left: 4px solid #246141; }
        .msg.error { border-color: #a01942; color: #a01942; }
        .estado { padding: .1rem .5rem; border: 1px solid currentColor; border-radius: 999px; font-size: .85rem; }
        .acciones { display: flex; gap: .6rem; flex-wrap: wrap; align-items: end; margin-top: 1rem; }
        label { display: grid; gap: .25rem; font-weight: 600; }
        input, textarea { padding: .5rem; border: 1px solid #82796d; border-radius: .3rem; font: inherit; }
        .tabs a { margin-right: 1rem; }
    </style>
</head>
<body>
<header><strong>GastroControl</strong><a href="{{ route('admin.solicitudes.index') }}">Solicitudes de clientes</a></header>
<main>
    @if (session('success'))<div class="msg" role="status">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="msg error" role="alert">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="msg error" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
