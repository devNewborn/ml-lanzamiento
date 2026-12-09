<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = $this->getInitialData();
        foreach ($products as $product) {
            Producto::withoutGlobalScopes()->firstOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }

    private function getInitialData(): array
    {
        return [
            [
                'slug' => 'cuernito',
                'nombre' => 'Cuernito con jamón y queso',
                'categoria' => 'almuerzo',
                'precio_centavos' => 2000,
                'descripcion' => 'Cuernito relleno de jamón, queso, lechuga, jitomate, aguacate y mayonesa',
            ],
            [
                'slug' => 'cafe-americano',
                'nombre' => 'Café americano',
                'categoria' => 'bebida',
                'precio_centavos' => 2500,
                'descripcion' => 'Café estilo americano, con un sabor fuerte y amargo, ideal para despertar',
            ],
            [
                'slug' => 'capuccino',
                'nombre' => 'Capuccino',
                'categoria' => 'bebida',
                'precio_centavos' => 3000,
                'descripcion' => 'Café estilo capuccino, con un sabor suave y cremoso, ideal para comenzar el día',
            ],
            [
                'slug' => 'panini',
                'nombre' => 'Panini',
                'categoria' => 'almuerzo',
                'precio_centavos' => 4000,
                'descripcion' => 'Panini de claras de huevo con espinaca y aderezo de la casa',
            ],
            [
                'slug' => 'galleta-chocolate',
                'nombre' => 'Galleta de chocolate',
                'categoria' => 'postre',
                'precio_centavos' => 2000,
                'descripcion' => 'Galleta de chocolate, como las de la abuela',
            ],
            [
                'slug' => 'galleta-arandanos',
                'nombre' => 'Galleta de arándanos',
                'categoria' => 'postre',
                'precio_centavos' => 2000,
                'descripcion' => 'Galleta de arándanos, como las de la abuela',
            ],
            [
                'slug' => 'pay-limon',
                'nombre' => 'Pay de limón',
                'categoria' => 'postre',
                'precio_centavos' => 3500,
                'descripcion' => 'Delicioso pay de limón casero, con una base de galleta y un relleno cremoso de limón',
            ],
            [
                'slug' => 'te-chai',
                'nombre' => 'Te chai',
                'categoria' => 'bebida',
                'precio_centavos' => 3500,
                'descripcion' => 'Te chai, con un sabor fuerte y aromático, ideal para relajarse',
            ],
        ];
    }
}
