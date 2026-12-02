@extends('layouts.app')
@section('title', 'Crear cuenta')
@section('content')
    <section class="cuentas-panel cuentas-editorial" aria-labelledby="titulo-cuenta">
        <header class="cuentas-intro"><h1 id="titulo-cuenta">Un lugar en nuestra mesa</h1><p>Crea tu cuenta en Restaurante Ancestral.</p>
            <img class="cuentas-foto" src="{{ Vite::asset('resources/images/anafre.jpg') }}" alt="" decoding="async">
        </header>
        <x-ui.card>
            <form method="POST" action="{{ route('registro.store') }}" data-cuenta-form>
                @csrf
                @include('auth.datos')
                @include('auth.campo-clave', ['name' => 'password', 'label' => 'Nueva contraseña', 'autocomplete' => 'new-password'])
                @include('auth.campo-clave', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'autocomplete' => 'new-password'])
                <x-ui.button type="submit">Crear cuenta</x-ui.button>
            </form>
            <div class="cuentas-pie">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></div>
        </x-ui.card>
    </section>
@endsection
