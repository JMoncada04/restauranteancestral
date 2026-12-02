@props(['name', 'label', 'type' => 'text', 'value' => null, 'id' => null, 'autocomplete' => null])
@php
    $id ??= $name;
    $error = $errors->first($name);
    $descripcion = trim($attributes->get('aria-describedby', '').' '.($error ? $id.'-error' : ''));
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @unless (in_array($type, ['password', 'file'], true)) value="{{ old($name, $value) }}" @endunless
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($error) aria-invalid="true" @endif
        @if ($descripcion) aria-describedby="{{ $descripcion }}" @endif
        {{ $attributes->except('aria-describedby') }}>
    @if ($error)<p class="field-error" id="{{ $id }}-error">{{ $error }}</p>@endif
</div>
