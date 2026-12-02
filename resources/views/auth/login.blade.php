@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
    <section class="cuentas-panel cuentas-editorial" aria-labelledby="titulo-cuenta">
        <header class="cuentas-intro"><h1 id="titulo-cuenta">Qué gusto tenerte de vuelta</h1><p>Inicia sesión en tu cuenta de Restaurante Ancestral.</p>
            <img class="cuentas-foto" src="{{ Vite::asset('resources/images/anafre.jpg') }}" alt="" decoding="async">
        </header>
        <x-ui.card>
            <form method="POST" action="{{ route('login.store') }}" data-cuenta-form>
                @csrf
                <x-ui.input name="email" label="Correo electrónico" type="email" autocomplete="email" maxlength="120" required />
                @include('auth.campo-clave', ['name' => 'password', 'label' => 'Contraseña', 'autocomplete' => 'current-password'])
                <div class="cuentas-opciones">
                    <label><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Recordarme</label>
                    <a href="{{ route('password.request') }}">Olvidé mi contraseña</a>
                </div>
                <x-ui.button type="submit">Iniciar sesión</x-ui.button>
            </form>
            <div class="cuentas-pie">¿Primera visita? <a href="{{ route('registro') }}">Crear una cuenta</a></div>
        </x-ui.card>
    </section>
@endsection
