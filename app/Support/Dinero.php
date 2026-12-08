<?php

namespace App\Support;

/** Los importes se manejan en centavos (enteros) para evitar errores de redondeo. */
class Dinero
{
    public static function centavos(string|int|float|null $valor): int
    {
        return (int) round(((float) $valor) * 100);
    }

    public static function formato(int $centavos): string
    {
        return config('portal.moneda', 'L').' '.number_format($centavos / 100, 2, '.', ',');
    }
}
