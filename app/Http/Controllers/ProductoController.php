<?php

namespace App\Http\Controllers;

use App\Enums\Categories;
use App\Models\Producto;


class ProductoController extends Controller
{
    public function index()
    {
        $products = Producto::orderBy('nombre')->get();
        return view('menu.index', compact('products'));
    }

    public function listByCategory(Categories $categoria)
    {
        $products = Producto::where('categoria', $categoria->value)->orderBy('nombre')->get();
        return view('menu.categoria', compact('products', 'categoria'));
    }

    public function show(Producto $producto)
    {
        return view('menu.producto', compact('producto'));
    }
}
