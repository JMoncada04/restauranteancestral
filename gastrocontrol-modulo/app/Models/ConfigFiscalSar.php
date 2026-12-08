<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigFiscalSar extends Model
{
    protected $table = 'config_fiscal_sar';
    protected $primaryKey = 'id_config';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['fecha_limite' => 'date', 'imprenta_fecha' => 'date', 'activo' => 'boolean'];
    }
}
