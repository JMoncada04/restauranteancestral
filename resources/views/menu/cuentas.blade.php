@guest('cliente')
    <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
    <x-ui.button variante="secundaria" :href="route('registro')">Registrarse</x-ui.button>
@else
    <a class="nav-link" href="{{ route('perfil') }}">Mi perfil</a>
    <form action="{{ route('logout') }}" method="POST" data-cuenta-form>
        @csrf
        <x-ui.button variante="secundaria" type="submit">Cerrar sesión</x-ui.button>
    </form>
@endguest
@push('scripts')
    @include('auth.interaccion')
@endpush
