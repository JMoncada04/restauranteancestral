<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContrasenaRequest;
use App\Http\Requests\PerfilRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function show(): View
    {
        return view('perfil.index', ['cuenta' => Auth::guard('cliente')->user()->load('cliente')]);
    }

    public function update(PerfilRequest $request): RedirectResponse
    {
        $actual = Auth::guard('cliente')->user();
        try {
            DB::transaction(function () use ($actual, $request) {
                $cuenta = $actual->newQuery()->lockForUpdate()->findOrFail($actual->getKey());
                $datos = $request->validated();
                if ($cuenta->email !== $datos['email']) {
                    Password::broker('cuentas')->deleteToken($cuenta);
                }
                $cuenta->cliente()->firstOrFail()->update([
                    'nombre_completo' => $datos['nombre_completo'],
                    'telefono' => $datos['telefono'] ?? null,
                    'email' => $datos['email'],
                ]);
                $cuenta->update(['email' => $datos['email']]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => __('validation.custom.email.unique')]);
        }
        return to_route('perfil')->with('success', 'Tus datos se actualizaron.');
    }

    public function password(ContrasenaRequest $request): RedirectResponse
    {
        $actual = Auth::guard('cliente')->user();
        DB::transaction(function () use ($actual, $request) {
            $cuenta = $actual->newQuery()->lockForUpdate()->findOrFail($actual->getKey());
            if (!Hash::check($request->validated('current_password'), $cuenta->getAuthPassword())) {
                throw ValidationException::withMessages(['current_password' => __('validation.current_password')]);
            }
            $cuenta->password_hash = Hash::driver('bcrypt')->make($request->validated('password'));
            $cuenta->setRememberToken(Str::random(60));
            $cuenta->saveOrFail();
            Password::broker('cuentas')->deleteToken($cuenta);
        });
        $request->session()->regenerate();
        return to_route('perfil')->with('success', __('passwords.reset'));
    }
}
