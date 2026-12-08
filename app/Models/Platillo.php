<?php

namespace App\Models;

use App\Support\Dinero;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Platillo extends Model
{
    protected $table = 'platillos';
    protected $primaryKey = 'id_platillo';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['disponible' => 'boolean'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaMenu::class, 'id_categoria', 'id_categoria');
    }

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('disponible', 1);
    }

    public function getPrecioCentavosAttribute(): int
    {
        return Dinero::centavos($this->precio);
    }
}
