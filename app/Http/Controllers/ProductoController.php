<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;


class ProductoController extends Controller
{
    public function index()
    {
        $products = Producto::with(['categoria', 'etiquetas'])
            ->orderBy('nombre')
            ->get();
        $categories = Categoria::select(['id', 'nombre'])->withCount('productos')->get();
        return view('menu.index', compact('products', 'categories'));
    }

    public function listByCategory(Categoria $categoria)
    {
        $products = Producto::with(['categoria', 'etiquetas'])
            ->where('categoria_id', $categoria->id)
            ->orderBy('nombre')
            ->get();
        return view('menu.categoria', compact('products', 'categoria'));
    }

    public function show(Producto $producto)
    {
        return view('menu.producto', compact('producto'));
    }
}
