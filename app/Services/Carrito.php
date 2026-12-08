<?php

namespace App\Services;

use App\Models\Platillo;
use Illuminate\Support\Collection;

/**
 * Carrito guardado en la sesión. Solo guarda id, cantidad y nota:
 * los nombres y precios se leen siempre de la base de datos.
 */
class Carrito
{
    private const CLAVE = 'carrito';

    /** @return array<int, array{cantidad:int, nota:?string}> */
    private function items(): array
    {
        return session(self::CLAVE, []);
    }

    public function cantidadTotal(): int
    {
        return (int) collect($this->items())->sum('cantidad');
    }

    public function agregar(int $idPlatillo, int $cantidad, ?string $nota = null): void
    {
        $items = $this->items();
        $max = (int) config('portal.max_cantidad');

        if (! isset($items[$idPlatillo]) && count($items) >= (int) config('portal.max_lineas')) {
            abort(422, 'Tu pedido ya tiene el máximo de platillos distintos.');
        }

        $actual = $items[$idPlatillo]['cantidad'] ?? 0;
        $items[$idPlatillo] = [
            'cantidad' => min($max, $actual + $cantidad),
            'nota' => $nota !== null && $nota !== '' ? $nota : ($items[$idPlatillo]['nota'] ?? null),
        ];
        session([self::CLAVE => $items]);
    }

    public function actualizar(int $idPlatillo, int $cantidad, ?string $nota = null): void
    {
        $items = $this->items();
        if (! isset($items[$idPlatillo])) {
            return;
        }
        $items[$idPlatillo] = ['cantidad' => min((int) config('portal.max_cantidad'), $cantidad), 'nota' => $nota ?: null];
        session([self::CLAVE => $items]);
    }

    public function quitar(int $idPlatillo): void
    {
        $items = $this->items();
        unset($items[$idPlatillo]);
        session([self::CLAVE => $items]);
    }

    public function vaciar(): void
    {
        session()->forget(self::CLAVE);
    }

    /**
     * Líneas con datos actuales. Los platillos que ya no existen o dejaron de
     * estar disponibles se eliminan del carrito.
     *
     * @return Collection<int, array{platillo:Platillo, cantidad:int, nota:?string, subtotal:int}>
     */
    public function lineas(): Collection
    {
        $items = $this->items();
        if ($items === []) {
            return collect();
        }

        $platillos = Platillo::disponibles()->whereIn('id_platillo', array_keys($items))->get()->keyBy('id_platillo');

        if ($platillos->count() !== count($items)) {
            $items = array_intersect_key($items, $platillos->all());
            session([self::CLAVE => $items]);
        }

        return collect($items)->map(function (array $item, int|string $id) use ($platillos) {
            $platillo = $platillos[$id];

            return [
                'platillo' => $platillo,
                'cantidad' => $item['cantidad'],
                'nota' => $item['nota'],
                'subtotal' => $platillo->precio_centavos * $item['cantidad'],
            ];
        })->values();
    }

    public function total(?Collection $lineas = null): int
    {
        return (int) ($lineas ?? $this->lineas())->sum('subtotal');
    }
}
