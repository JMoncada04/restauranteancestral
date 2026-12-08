<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnviarSolicitudRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'mesa' => ['required', 'integer', 'min:1', 'max:'.config('portal.mesas')],
            'notas' => ['nullable', 'string', 'max:255'],
            'token_envio' => ['required', 'string', 'size:36'],
        ];
    }

    public function messages(): array
    {
        return [
            'mesa.required' => 'Escribe tu número de mesa.',
            'mesa.integer' => 'El número de mesa debe ser un número.',
            'mesa.min' => 'Escribe un número de mesa entre 1 y '.config('portal.mesas').'.',
            'mesa.max' => 'Escribe un número de mesa entre 1 y '.config('portal.mesas').'.',
        ];
    }

    public function attributes(): array
    {
        return ['notas' => 'notas', 'mesa' => 'mesa'];
    }
}
