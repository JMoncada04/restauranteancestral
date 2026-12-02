<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\LogoutRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class SesionController extends Controller
{
    public function store(LoginRequest $request): RedirectResponse
    {
        $clave = 'cuentas:login:'.hash('sha256', $request->validated('email').'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($clave)]),
            ]);
        }

        if (!Auth::guard('cliente')->attempt($request->safe()->only(['email', 'password']), $request->boolean('remember'))) {
            RateLimiter::hit($clave, 60);
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();
        $destino = $request->session()->pull('url.intended');
        $origen = $request->getSchemeAndHttpHost();
        if (is_string($destino) && str_starts_with($destino, $origen.'/')) {
            $destino = substr($destino, strlen($origen));
        }
        if (is_string($destino) && preg_match('~^/(?!/)[^\x00-\x20\x7f\\\\]*$~D', $destino)) {
            return redirect()->away($origen.$destino);
        }
        return to_route('home');
    }

    public function destroy(LogoutRequest $request): RedirectResponse
    {
        Auth::guard('cliente')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('home')->with('success', 'Has cerrado sesión.');
    }
}
