@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
    <section class="hero" aria-labelledby="bienvenida">
        <div class="hero-copy">
            <h1 id="bienvenida"><span>Restaurante</span> Ancestral</h1>
            <p>Tu pedido comienza en la mesa.</p>
            @if (Route::has('catalogo.index'))
                <x-ui.button :href="route('catalogo.index')">Ver el menú</x-ui.button>
            @else
                @guest('cliente')
                    <x-ui.button :href="route('login')">Iniciar sesión</x-ui.button>
                @else
                    <x-ui.button :href="route('perfil')">Mi perfil</x-ui.button>
                @endguest
            @endif
        </div>
        <div class="table-setting" role="img" aria-label="Un anafre de barro al centro de la mesa, rodeado de tortillas tostadas."></div>
    </section>
    <section class="steps" aria-labelledby="como-pedir">
        <h2 id="como-pedir">Cómo hacer tu pedido</h2>
        <ol role="list">
            @foreach (['Escribe tu número de mesa', 'Arma tu pedido', 'El personal lo aprueba'] as $paso)
                <li><span aria-hidden="true">0{{ $loop->iteration }}</span>{{ $paso }}</li>
            @endforeach
        </ol>
    </section>
@endsection
