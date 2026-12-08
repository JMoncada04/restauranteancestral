<?php

namespace Tests\Unit;

use App\Support\Dinero;
use PHPUnit\Framework\TestCase;

class DineroTest extends TestCase
{
    public function test_convierte_a_centavos_sin_error_de_redondeo(): void
    {
        $this->assertSame(1999, Dinero::centavos('19.99'));
        $this->assertSame(1010, Dinero::centavos(10.10));
        $this->assertSame(0, Dinero::centavos(null));
    }
}
