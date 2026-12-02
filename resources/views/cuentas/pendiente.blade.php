@extends('layouts.app')
@section('title', $titulo)
@section('content')
    <section class="pending">
        <h1>{{ $titulo }}</h1>
        <x-ui.empty-state titulo="En construcción">
            <x-ui.button variante="secundaria" :href="route('home')">Volver al inicio</x-ui.button>
        </x-ui.empty-state>
    </section>
@endsection
