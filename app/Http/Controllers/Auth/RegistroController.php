<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroRequest;
use App\Models\Cliente;
use App\Models\CuentaCliente;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegistroController extends Controller
{
    public function store(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->safe()->only(['nombre_completo', 'email', 'telefono']);
        $hash = Hash::driver('bcrypt')->make($request->validated('password'));

        try {
            $cuenta = DB::transaction(function () use ($datos, $hash) {
                $cliente = Cliente::create($datos + ['dni_rtn' => null]);
                $cuenta = new CuentaCliente(['email' => $datos['email']]);
                $cuenta->cliente()->associate($cliente);
                $cuenta->password_hash = $hash;
                $cuenta->saveOrFail();
                return $cuenta;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => __('validation.custom.email.unique')]);
        }

        Auth::guard('cliente')->login($cuenta);
        $request->session()->regenerate();
        return to_route('home')->with('success', 'Te damos la bienvenida a Restaurante Ancestral.');
    }
}
