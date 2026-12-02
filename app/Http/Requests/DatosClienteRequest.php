<?php

namespace App\Http\Requests;


class DatosClienteRequest extends CorreoRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['nombre_completo'] = ['required', 'string', 'max:150'];
        $rules['telefono'] = ['nullable', 'string', 'max:30', 'regex:/\A[0-9+ -]+\z/'];
        return $rules;
    }
}
