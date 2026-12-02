<?php

return [
    'required' => 'Completa el campo :attribute.',
    'email' => 'Escribe un correo electrónico válido.',
    'string' => 'El campo :attribute debe ser texto.',
    'boolean' => 'El valor de :attribute no es válido.',
    'max' => ['string' => 'El campo :attribute admite hasta :max caracteres.'],
    'min' => ['string' => 'El campo :attribute debe tener al menos :min caracteres.'],
    'confirmed' => 'La confirmación de la contraseña no coincide.',
    'current_password' => 'La contraseña actual es incorrecta.',
    'bcrypt' => 'La contraseña admite hasta 72 bytes y no admite caracteres nulos.',
    'custom' => [
        'telefono' => ['regex' => 'Usa solo números, espacios, signos + y guiones.'],
        'email' => ['unique' => 'El correo ya está registrado.'],
    ],
    'attributes' => [
        'email' => 'correo electrónico', 'nombre_completo' => 'nombre completo',
        'password' => 'contraseña', 'current_password' => 'contraseña actual',
        'telefono' => 'teléfono', 'remember' => 'recordarme', 'token' => 'enlace',
    ],
];
