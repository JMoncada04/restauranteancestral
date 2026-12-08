<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMenu;
use App\Models\Platillo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'categoria' => ['nullable', 'integer', 'min:1'],
            'q' => ['nullable', 'string', 'max:60'],
            'max_precio' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'orden' => ['nullable', 'in:nombre,precio_asc,precio_desc'],
        ], [], ['q' => 'búsqueda', 'max_precio' => 'precio máximo']);

        $consulta = Platillo::disponibles()->with('categoria');

        if (! empty($filtros['categoria'])) {
            $consulta->where('id_categoria', $filtros['categoria']);
        }
        if (! empty($filtros['q'])) {
            $texto = '%'.addcslashes($filtros['q'], '%_\\').'%';
            $consulta->where(fn ($q) => $q->where('nombre', 'like', $texto)->orWhere('descripcion', 'like', $texto));
        }
        if (isset($filtros['max_precio']) && $filtros['max_precio'] !== '') {
            $consulta->where('precio', '<=', $filtros['max_precio']);
        }

        match ($filtros['orden'] ?? 'nombre') {
            'precio_asc' => $consulta->orderBy('precio')->orderBy('nombre'),
            'precio_desc' => $consulta->orderByDesc('precio')->orderBy('nombre'),
            default => $consulta->orderBy('nombre'),
        };

        return view('catalogo.index', [
            'platillos' => $consulta->paginate(config('portal.platillos_por_pagina'))->withQueryString(),
            'categorias' => CategoriaMenu::where('activa', 1)->orderBy('orden')->orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }
}
