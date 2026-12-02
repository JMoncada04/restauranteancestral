<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class RegistroRequest extends DatosClienteRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['email'][] = Rule::unique('cuentas_cliente', 'email');
        $rules['password'] = ContrasenaRequest::nueva();
        return $rules;
    }
}
