<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarCarritoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'cantidad' => ['required', 'integer', 'min:1', 'max:'.config('portal.max_cantidad')],
            'nota' => ['nullable', 'string', 'max:160'],
        ];
    }
}
