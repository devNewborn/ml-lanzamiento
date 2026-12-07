<?php

namespace App\Http\Controllers;

use App\Enums\Categories;


class ProductoController extends Controller
{
    public function index()
    {
        $products = config('menu');
        return view('menu.index', compact('products'));
    }

    public function listByCategory(Categories $categoria)
    {
        $products = collect(config('menu'))->where('categoria', $categoria->value);
        return view('menu.categoria', compact('products', 'categoria'));
    }

    public function show(array $producto)
    {
        return view('menu.producto', compact('producto'));
    }
}
