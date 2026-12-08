<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgregarAlCarritoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id_platillo' => ['required', 'integer', Rule::exists('platillos', 'id_platillo')->where('disponible', 1)],
            'cantidad' => ['required', 'integer', 'min:1', 'max:'.config('portal.max_cantidad')],
            'nota' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return ['id_platillo.exists' => 'Ese platillo ya no está disponible.'];
    }

    public function attributes(): array
    {
        return ['id_platillo' => 'platillo', 'nota' => 'nota'];
    }
}
