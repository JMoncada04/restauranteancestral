<?php

namespace App\Http\Requests;



class RestablecerRequest extends CorreoRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['token'] = ['required', 'string', 'max:255'];
        $rules['password'] = ContrasenaRequest::nueva();
        return $rules;
    }
}
