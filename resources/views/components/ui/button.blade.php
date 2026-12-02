@props([
    'variante' => 'principal',
    'href' => null,
    'disabled' => false,
    'loading' => false,
    'loadingLabel' => 'Procesando…',
])
@php
    $clase = 'btn btn-'.(in_array($variante, ['principal', 'secundaria', 'peligro'], true) ? $variante : 'principal');
    $inactivo = $disabled || $loading;
    $contenido = $loading ? $loadingLabel : $slot;
@endphp
@if ($href !== null)
    <a @if ($inactivo) role="link" aria-disabled="true" @else href="{{ $href }}" @endif
        @if ($loading) aria-busy="true" @endif {{ $attributes->class($clase) }}>{{ $contenido }}</a>
@else
    <button @disabled($inactivo) @if ($loading) aria-busy="true" @endif
        {{ $attributes->class($clase)->merge(['type' => 'button']) }}>{{ $contenido }}</button>
@endif
