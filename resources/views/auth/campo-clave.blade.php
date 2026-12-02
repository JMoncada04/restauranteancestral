@php($esNueva = $name === 'password' && $autocomplete === 'new-password')
<div class="cuentas-clave">
    <x-ui.input :name="$name" :label="$label" type="password" :autocomplete="$autocomplete"
        :aria-describedby="$esNueva ? $name.'-ayuda' : null" required />
    <button hidden type="button" data-clave="{{ $name }}" aria-controls="{{ $name }}"
        aria-label="Mostrar contraseña ({{ $label }})" aria-pressed="false">Mostrar</button>
    @if ($esNueva)
        <p class="cuentas-ayuda" id="{{ $name }}-ayuda">Usa al menos 8 caracteres.</p>
    @endif
</div>
