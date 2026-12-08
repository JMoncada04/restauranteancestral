<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnviarSolicitudRequest;
use App\Models\Mesa;
use App\Models\SolicitudPedido;
use App\Services\Carrito;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SolicitudController extends Controller
{
    public function __construct(private Carrito $carrito)
    {
    }

    private function idCliente(): int
    {
        return (int) Auth::guard('cliente')->user()->id_cliente;
    }

    public function index(): View
    {
        $solicitudes = SolicitudPedido::with('mesaRegistro')
            ->where('id_cliente', $this->idCliente())
            ->orderByDesc('id_solicitud')
            ->paginate(10);

        return view('pedidos.index', [
            'solicitudes' => $solicitudes
        ]);
    }

    public function show(int $solicitud): View
    {
        $solicitud = SolicitudPedido::with([
            'detalles.platillo',
            'mesaRegistro'
        ])
            ->where('id_cliente', $this->idCliente())
            ->findOrFail($solicitud);

        return view('pedidos.show', [
            'solicitud' => $solicitud
        ]);
    }

    public function store(
        EnviarSolicitudRequest $request
    ): RedirectResponse {
        $datos = $request->validated();

        if (! hash_equals(
            (string) $request->session()->get('token_envio'),
            $datos['token_envio']
        )) {
            return to_route('carrito.index')->with(
                'error',
                'Ese pedido ya se envió o venció. Revisa tu pedido e inténtalo de nuevo.'
            );
        }

        $lineas = $this->carrito->lineas();

        if ($lineas->isEmpty()) {
            return to_route('carrito.index')->with(
                'error',
                'Tu pedido está vacío.'
            );
        }

        $mesa = Mesa::where(
            'numero_mesa',
            (int) $datos['mesa']
        )->first();

        if (! $mesa) {
            return to_route('carrito.index')->with(
                'error',
                'El número de mesa ingresado no existe.'
            );
        }

        if (
            filled($datos['notas'] ?? null) ||
            $lineas->contains(
                fn (array $linea) => filled($linea['nota'] ?? null)
            )
        ) {
            return to_route('carrito.index')->with(
                'error',
                'Por el momento no se pueden guardar notas. Elimina las notas del pedido para continuar.'
            );
        }

        $idCliente = $this->idCliente();

        $pendientes = SolicitudPedido::where(
            'id_cliente',
            $idCliente
        )
            ->where('estado', SolicitudPedido::PENDIENTE)
            ->count();

        if ($pendientes >= (int) config('portal.max_pendientes')) {
            return to_route('pedidos.index')->with(
                'error',
                'Ya tienes varios pedidos esperando aprobación. Espera a que el personal los atienda.'
            );
        }

        try {
            $solicitud = DB::transaction(
                function () use ($datos, $lineas, $idCliente, $mesa) {
                    $subtotal = $lineas->sum(
                        fn (array $linea) =>
                            $linea['platillo']->precio_centavos *
                            $linea['cantidad']
                    ) / 100;

                    $solicitud = SolicitudPedido::create([
                        'id_cliente' => $idCliente,
                        'id_mesa' => $mesa->id_mesa,
                        'estado' => SolicitudPedido::PENDIENTE,
                        'metodo_pago' => 'Caja',
                        'subtotal_referencial' => $subtotal,
                        'token_envio' => $datos['token_envio'],
                    ]);

                    $solicitud->detalles()->createMany(
                        $lineas->map(fn (array $linea) => [
                            'id_platillo' => $linea['platillo']->id_platillo,
                            'precio_unitario' => $linea['platillo']->precio_centavos / 100,
                            'cantidad' => $linea['cantidad'],
                        ])->all()
                    );

                    return $solicitud;
                }
            );
        } catch (UniqueConstraintViolationException) {
            return to_route('carrito.index')->with(
                'error',
                'Ese pedido ya se envió.'
            );
        }

        $this->carrito->vaciar();
        $request->session()->forget('token_envio');

        return to_route('pedidos.show', $solicitud->id_solicitud)
            ->with(
                'success',
                'Enviamos tu pedido. El personal lo revisará en un momento.'
            );
    }

    public function cancelar(int $solicitud): RedirectResponse
    {
        $cambiadas = SolicitudPedido::where(
            'id_cliente',
            $this->idCliente()
        )
            ->where('id_solicitud', $solicitud)
            ->where('estado', SolicitudPedido::PENDIENTE)
            ->update([
                'estado' => SolicitudPedido::CANCELADA,
                'revisado_en' => now(),
            ]);

        return to_route('pedidos.show', $solicitud)->with(
            $cambiadas ? 'success' : 'error',
            $cambiadas
                ? 'Cancelaste tu pedido.'
                : 'Este pedido ya no se puede cancelar.'
        );
    }
}