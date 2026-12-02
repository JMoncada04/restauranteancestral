@props(['titulo'])
<x-ui.card {{ $attributes->class('empty-state') }}>
    <h2>{{ $titulo }}</h2>
    {{ $slot }}
</x-ui.card>
