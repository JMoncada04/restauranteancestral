@extends('admin.layout')
@section('title', 'Solicitudes de clientes')
@section('content')
    <h1>Solicitudes de clientes @if ($pendientes > 0)<small>({{ $pendientes }} pendientes)</small>@endif</h1>
    <p class="tabs">
        @foreach (['pendiente' => 'Pendientes', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas', 'cancelada' => 'Canceladas', 'todas' => 'Todas'] as $valor => $texto)
            <a href="{{ route('admin.solicitudes.index', ['estado' => $valor]) }}" @if ($estado === $valor) aria-current="page" style="font-weight:700" @endif>{{ $texto }}</a>
        @endforeach
    </p>
    @if ($solicitudes->isEmpty())
        <p>No hay solicitudes en esta vista.</p>
    @else
        <table>
            <thead><tr><th>N.º</th><th>Hora</th><th>Mesa</th><th>Cliente</th><th>Platillos</th><th>Total</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @foreach ($solicitudes as $s)
                <tr>
                    <td>{{ $s->id_solicitud }}</td>
                    <td>{{ $s->creado_en?->format('d/m H:i') }}</td>
                    <td><strong>{{ $s->mesa }}</strong></td>
                    <td>{{ $s->cliente?->nombre_completo }}</td>
                    <td>{{ $s->detalles_count }}</td>
                    <td>{{ \App\Support\Dinero::formato(\App\Support\Dinero::centavos($s->total)) }}</td>
                    <td><span class="estado">{{ $s->etiqueta_estado }}</span></td>
                    <td><a class="btn" href="{{ route('admin.solicitudes.show', $s->id_solicitud) }}">Ver</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $solicitudes->links() }}
    @endif
@if ($estado === 'pendiente')
    @push('scripts')
        <script>
            // Actualiza la lista de pendientes cada 30 segundos mientras la pestaña esté visible.
            setInterval(() => { if (document.visibilityState === 'visible') location.reload(); }, 30000);
        </script>
    @endpush
@endif
@endsection
