<?php

namespace App\View\Components;

use App\Models\Producto;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Number;
use Illuminate\View\Component;

class ProductoCard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public Producto $producto,
    ) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.producto-card');
    }
}
