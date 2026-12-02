<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestablecerRequest;
use App\Http\Requests\SolicitarEnlaceRequest;
use App\Models\CuentaCliente;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class RecuperacionController extends Controller
{
    public function enviar(SolicitarEnlaceRequest $request): RedirectResponse
    {
        $clave = 'cuentas:enlace:'.$request->ip();
        if (!RateLimiter::tooManyAttempts($clave, 5)) {
            RateLimiter::hit($clave, 60);
            Password::broker('cuentas')->sendResetLink($request->safe()->only(['email']));
        }
        return to_route('password.request')->with('status', __('passwords.sent'));
    }

    public function actualizar(RestablecerRequest $request): RedirectResponse
    {
        $clave = 'cuentas:reset:'.$request->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            return to_route('password.request')->withErrors(['email' => __('passwords.throttled')]);
        }
        RateLimiter::hit($clave, 60);
        $datos = $request->validated();
        $estado = DB::transaction(function () use ($datos) {
            // Serializa dos envíos del mismo enlace antes de validar y consumir el token.
            CuentaCliente::where('email', $datos['email'])->lockForUpdate()->first();
            return Password::broker('cuentas')->reset($datos, function (CuentaCliente $cuenta, string $password) {
                $cuenta->password_hash = Hash::driver('bcrypt')->make($password);
                $cuenta->setRememberToken(Str::random(60));
                $cuenta->saveOrFail();
                event(new PasswordReset($cuenta));
            });
        });
        if ($estado !== Password::PASSWORD_RESET) {
            return to_route('password.request')->withErrors(['email' => __('passwords.token')]);
        }
        return to_route('login')->with('status', __('passwords.reset'));
    }
}
