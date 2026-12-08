<?php

namespace App\Support;

/** Convierte importes a texto: «Doce mil quinientos Lempiras con 50/100». */
class NumeroLetras
{
    private const UNIDADES = ['cero', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve', 'veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'];
    private const DECENAS = [3 => 'treinta', 4 => 'cuarenta', 5 => 'cincuenta', 6 => 'sesenta', 7 => 'setenta', 8 => 'ochenta', 9 => 'noventa'];
    private const CENTENAS = [1 => 'ciento', 2 => 'doscientos', 3 => 'trescientos', 4 => 'cuatrocientos', 5 => 'quinientos', 6 => 'seiscientos', 7 => 'setecientos', 8 => 'ochocientos', 9 => 'novecientos'];

    public static function lempiras(int $centavos): string
    {
        $lempiras = intdiv($centavos, 100);
        $cts = $centavos % 100;
        $texto = self::apocope($lempiras);
        $texto = mb_strtoupper(mb_substr($texto, 0, 1)).mb_substr($texto, 1);
        $moneda = $lempiras === 1 ? 'Lempira' : 'Lempiras';
        if ($lempiras >= 1000000 && $lempiras % 1000000 === 0) {
            $moneda = 'de Lempiras';
        }

        return sprintf('%s %s con %02d/100', $texto, $moneda, $cts);
    }

    private static function menosDeMil(int $n): string
    {
        if ($n === 100) {
            return 'cien';
        }
        $partes = [];
        $c = intdiv($n, 100);
        $r = $n % 100;
        if ($c > 0) {
            $partes[] = self::CENTENAS[$c];
        }
        if ($r > 0) {
            if ($r < 30) {
                $partes[] = self::UNIDADES[$r];
            } else {
                $d = intdiv($r, 10);
                $u = $r % 10;
                $partes[] = self::DECENAS[$d].($u > 0 ? ' y '.self::UNIDADES[$u] : '');
            }
        }

        return implode(' ', $partes);
    }

    private static function texto(int $n): string
    {
        if ($n === 0) {
            return 'cero';
        }
        if ($n < 1000) {
            return self::menosDeMil($n);
        }
        $partes = [];
        $millones = intdiv($n, 1000000);
        $resto = $n % 1000000;
        if ($millones > 0) {
            $partes[] = $millones === 1 ? 'un millón' : self::apocope($millones).' millones';
        }
        $miles = intdiv($resto, 1000);
        $r = $resto % 1000;
        if ($miles > 0) {
            $partes[] = $miles === 1 ? 'mil' : self::apocope($miles).' mil';
        }
        if ($r > 0) {
            $partes[] = self::menosDeMil($r);
        }

        return implode(' ', $partes);
    }

    /** «uno» y «veintiuno» pierden la vocal final delante de un sustantivo. */
    private static function apocope(int $n): string
    {
        $t = self::texto($n);
        if (str_ends_with($t, 'veintiuno')) {
            return substr($t, 0, -strlen('veintiuno')).'veintiún';
        }
        if (str_ends_with($t, ' uno')) {
            return substr($t, 0, -strlen(' uno')).' un';
        }

        return $t === 'uno' ? 'un' : $t;
    }
}
