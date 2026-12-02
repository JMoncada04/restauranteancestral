<?php

namespace App\Http\Requests;



class LoginRequest extends CorreoRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['password'] = ['required', 'string'];
        $rules['remember'] = ['sometimes', 'boolean'];
        return $rules;
    }
}
