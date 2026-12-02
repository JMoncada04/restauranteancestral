<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PerfilRequest extends DatosClienteRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['email'][] = Rule::unique('cuentas_cliente', 'email')->ignore(Auth::guard('cliente')->user());
        return $rules;
    }
}
