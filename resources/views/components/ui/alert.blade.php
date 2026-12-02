@props(['tipo' => 'informacion'])
@php
    $etiquetas = ['exito' => 'Éxito', 'error' => 'Error', 'advertencia' => 'Advertencia', 'informacion' => 'Información'];
    $tipo = array_key_exists($tipo, $etiquetas) ? $tipo : 'informacion';
@endphp
<div role="{{ in_array($tipo, ['error', 'advertencia'], true) ? 'alert' : 'status' }}" {{ $attributes->class('alert alert-'.$tipo) }}>
    <strong>{{ $etiquetas[$tipo] }}</strong>
    <div>{{ $slot }}</div>
</div>
