<?php

namespace Tests\Unit;

use App\Support\CalculoSar;
use App\Support\NumeroLetras;
use PHPUnit\Framework\TestCase;

class FacturaSarTest extends TestCase
{
    public function test_desglosa_isv_incluido_en_el_precio(): void
    {
        $r = CalculoSar::desglosar([['total' => 37000, 'tasa' => 15], ['total' => 6000, 'tasa' => 18]]);

        $this->assertSame(32174, $r['gravado_15']);
        $this->assertSame(4826, $r['isv_15']);
        $this->assertSame(5085, $r['gravado_18']);
        $this->assertSame(915, $r['isv_18']);
        $this->assertSame(43000, $r['total']);
    }

    public function test_isv_se_suma_cuando_el_precio_no_lo_incluye(): void
    {
        $r = CalculoSar::desglosar([['total' => 10000, 'tasa' => 15]], false);
        $this->assertSame(1500, $r['isv_15']);
        $this->assertSame(11500, $r['total']);
    }

    public function test_exento_y_exonerado_no_llevan_isv(): void
    {
        $r = CalculoSar::desglosar([['total' => 5000, 'tasa' => 0]]);
        $this->assertSame(5000, $r['exento']);
        $this->assertSame(0, $r['isv_15']);

        $e = CalculoSar::desglosar([['total' => 11500, 'tasa' => 15]], true, true);
        $this->assertSame(10000, $e['exonerado']);
        $this->assertSame(10000, $e['total']);
    }

    public function test_total_en_letras(): void
    {
        $this->assertSame('Un Lempira con 00/100', NumeroLetras::lempiras(100));
        $this->assertSame('Veintiún Lempiras con 00/100', NumeroLetras::lempiras(2100));
        $this->assertSame('Cuatrocientos treinta Lempiras con 00/100', NumeroLetras::lempiras(43000));
        $this->assertSame('Mil un Lempiras con 00/100', NumeroLetras::lempiras(100100));
        $this->assertSame('Ciento veintiún Lempiras con 50/100', NumeroLetras::lempiras(12150));
        $this->assertSame('Un millón de Lempiras con 00/100', NumeroLetras::lempiras(100000000));
        $this->assertSame('Cien Lempiras con 05/100', NumeroLetras::lempiras(10005));
    }
}
