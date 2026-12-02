<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class RestablecerContrasena extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $ruta = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);

        return (new MailMessage)->subject('Restablecer contraseña · Restaurante Ancestral')
            ->view('auth.correo', [
                'url' => rtrim(config('app.url'), '/').'/'.ltrim($ruta, '/'),
                'minutos' => config('auth.passwords.cuentas.expire'),
            ]);
    }
}
