@extends('layouts.app')
@section('title', 'Restablecer contraseña')
@section('content')
    <section class="cuentas-panel cuentas-editorial" aria-labelledby="titulo-cuenta">
        <header class="cuentas-intro"><h1 id="titulo-cuenta">Restablecer contraseña</h1><p>Elige la contraseña que usarás para volver a iniciar sesión.</p>
        </header>
        <x-ui.card>
            <form method="POST" action="{{ route('password.update') }}" data-cuenta-form>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <x-ui.input name="email" label="Correo electrónico" type="email" autocomplete="email" maxlength="120" :value="is_string(request()->query('email')) ? request()->query('email') : ''" required />
                @include('auth.campo-clave', ['name' => 'password', 'label' => 'Nueva contraseña', 'autocomplete' => 'new-password'])
                @include('auth.campo-clave', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'autocomplete' => 'new-password'])
                <x-ui.button type="submit">Guardar contraseña</x-ui.button>
            </form>
            <div class="cuentas-pie"><a href="{{ route('password.request') }}">Solicitar otro enlace</a></div>
        </x-ui.card>
    </section>
@endsection
