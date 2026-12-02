<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrasenaRequest extends FormRequest
{
    public static function nueva(): array
    {
        return ['bail', 'required', 'string', 'min:8', 'confirmed', function ($attribute, $value, $fail) {
            if (strlen($value) > 72 || str_contains($value, "\0")) {
                $fail(__('validation.bcrypt'));
            }
        }];
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:cliente'],
            'password' => self::nueva(),
        ];
    }
}
