@extends('layouts.app')
@section('title', 'Mi perfil')
@section('content')
    <section class="cuentas-panel cuentas-perfil" aria-labelledby="titulo-cuenta">
        <header class="cuentas-intro"><h1 id="titulo-cuenta">Mi perfil</h1><p>Hola, {{ $cuenta->cliente->nombre_completo }}.</p></header>
        <div class="cuentas-columnas">
            <x-ui.card>
                <h2>Datos de contacto</h2>
                <form method="POST" action="{{ route('perfil.update') }}" data-cuenta-form>
                    @csrf
                    @method('PUT')
                    @include('auth.datos')
                    <x-ui.button type="submit">Guardar datos</x-ui.button>
                </form>
            </x-ui.card>
            <x-ui.card>
                <h2 id="cambiar-contrasena">Cambiar contraseña</h2>
                <form method="POST" action="{{ route('perfil.password') }}" data-cuenta-form>
                    @csrf
                    @method('PUT')
                    @include('auth.campo-clave', ['name' => 'current_password', 'label' => 'Contraseña actual', 'autocomplete' => 'current-password'])
                    @include('auth.campo-clave', ['name' => 'password', 'label' => 'Nueva contraseña', 'autocomplete' => 'new-password'])
                    @include('auth.campo-clave', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'autocomplete' => 'new-password'])
                    <x-ui.button type="submit">Cambiar contraseña</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </section>
@endsection
