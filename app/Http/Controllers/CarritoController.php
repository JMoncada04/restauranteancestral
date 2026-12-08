<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarCarritoRequest;
use App\Http\Requests\AgregarAlCarritoRequest;
use App\Models\Platillo;
use App\Services\Carrito;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function __construct(private Carrito $carrito)
    {
    }

    public function index(Request $request): View
    {
        if (Auth::guard('cliente')->guest()) {
            // Tras iniciar sesión el cliente vuelve a su pedido.
            $request->session()->put('url.intended', route('carrito.index'));
        }

        // El token evita que un doble clic envíe dos veces la misma solicitud.
        if (! $request->session()->has('token_envio')) {
            $request->session()->put('token_envio', (string) Str::uuid());
        }

        $lineas = $this->carrito->lineas();

        return view('carrito.index', [
            'lineas' => $lineas,
            'total' => $this->carrito->total($lineas),
            'token' => $request->session()->get('token_envio'),
        ]);
    }

    public function agregar(AgregarAlCarritoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $this->carrito->agregar((int) $datos['id_platillo'], (int) $datos['cantidad'], $datos['nota'] ?? null);
        $platillo = Platillo::findOrFail($datos['id_platillo']);

        return back()->with('success', 'Agregamos «'.$platillo->nombre.'» a tu pedido.');
    }

    public function actualizar(ActualizarCarritoRequest $request, int $platillo): RedirectResponse
    {
        $datos = $request->validated();
        $this->carrito->actualizar($platillo, (int) $datos['cantidad'], $datos['nota'] ?? null);

        return to_route('carrito.index')->with('success', 'Actualizamos tu pedido.');
    }

    public function quitar(int $platillo): RedirectResponse
    {
        $this->carrito->quitar($platillo);

        return to_route('carrito.index')->with('success', 'Quitamos el platillo de tu pedido.');
    }

    public function vaciar(): RedirectResponse
    {
        $this->carrito->vaciar();

        return to_route('carrito.index')->with('success', 'Vaciamos tu pedido.');
    }
}
