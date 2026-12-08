<?php

namespace App\Support;

/**
 * Desglose de importes para la factura SAR. Todo en centavos enteros.
 * Cada línea: ['total' => centavos (después de descuento), 'tasa' => 15|18|0].
 */
class CalculoSar
{
    /**
     * @param  array<int, array{total:int, tasa:int}>  $lineas
     * @return array{gravado_15:int, gravado_18:int, isv_15:int, isv_18:int, exento:int, exonerado:int, total:int}
     */
    public static function desglosar(array $lineas, bool $preciosIncluyenIsv = true, bool $exonerado = false): array
    {
        $suma = [15 => 0, 18 => 0, 0 => 0];
        foreach ($lineas as $linea) {
            $tasa = in_array($linea['tasa'], [15, 18], true) ? $linea['tasa'] : 0;
            $suma[$tasa] += $linea['total'];
        }

        $r = ['gravado_15' => 0, 'gravado_18' => 0, 'isv_15' => 0, 'isv_18' => 0, 'exento' => $suma[0], 'exonerado' => 0];

        if ($exonerado) {
            // Compra exonerada: no se cobra ISV sobre lo que normalmente es gravado.
            $r['exonerado'] = $suma[15] + $suma[18];
            if ($preciosIncluyenIsv) {
                $r['exonerado'] = (int) round($suma[15] * 100 / 115) + (int) round($suma[18] * 100 / 118);
            }
        } else {
            foreach ([15, 18] as $tasa) {
                if ($preciosIncluyenIsv) {
                    $base = (int) round($suma[$tasa] * 100 / (100 + $tasa));
                    $isv = $suma[$tasa] - $base;
                } else {
                    $base = $suma[$tasa];
                    $isv = (int) round($base * $tasa / 100);
                }
                $r['gravado_'.$tasa] = $base;
                $r['isv_'.$tasa] = $isv;
            }
        }

        $r['total'] = $r['gravado_15'] + $r['gravado_18'] + $r['isv_15'] + $r['isv_18'] + $r['exento'] + $r['exonerado'];

        return $r;
    }
}
