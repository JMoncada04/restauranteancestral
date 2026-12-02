@extends('layouts.app')
@section('title', 'Recuperar contraseña')
@section('content')
    <section class="cuentas-panel cuentas-editorial" aria-labelledby="titulo-cuenta">
        <header class="cuentas-intro"><h1 id="titulo-cuenta">Recuperar contraseña</h1><p>Te enviaremos un enlace al correo asociado a tu cuenta.</p>
        </header>
        <x-ui.card>
            <form method="POST" action="{{ route('password.email') }}" data-cuenta-form>
                @csrf

                <x-ui.input name="email" label="Correo electrónico" type="email" autocomplete="email" maxlength="120" required />
                <x-ui.button type="submit">Solicitar enlace</x-ui.button>
            </form>
            <div class="cuentas-pie"><a href="{{ route('login') }}">Volver a iniciar sesión</a></div>
        </x-ui.card>
    </section>
@endsection
