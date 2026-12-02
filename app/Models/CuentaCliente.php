<?php

namespace App\Models;

use App\Notifications\RestablecerContrasena;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class CuentaCliente extends Authenticatable implements CanResetPassword
{
    use Notifiable;

    protected $table = 'cuentas_cliente';
    protected $primaryKey = 'id_cuenta';
    public $timestamps = false;
    protected $authPasswordName = 'password_hash';
    protected $fillable = ['email'];
    protected $hidden = ['password_hash', 'remember_token'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RestablecerContrasena($token));
    }
}
