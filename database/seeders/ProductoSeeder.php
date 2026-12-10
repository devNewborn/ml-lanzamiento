<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Etiqueta;
use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = $this->getInitialData();
        $tags = Etiqueta::pluck('id');
        foreach ($products as $product) {
            $tagNames = $product['etiquetas'];
            unset($product['etiquetas']);
            $savedProduct = Producto::withoutGlobalScopes()->firstOrCreate(
                ['slug' => $product['slug']],
                $product
            );

            $tags = Etiqueta::whereIn('nombre', $tagNames)->pluck('id');
            Log::info('tags: ' . $tags);
            $savedProduct->etiquetas()->sync($tags->all());
        }
    }

    private function getInitialData(): array
    {
        $categories = Categoria::pluck('id', 'slug');
        $data = [
            [
                'slug' => 'cuernito',
                'nombre' => 'Cuernito con jamón y queso',
                'categoria_id' => $categories['almuerzo'],
                'precio_centavos' => 2000,
                'descripcion' => 'Cuernito relleno de jamón, queso, lechuga, jitomate, aguacate y mayonesa',
                'etiquetas' => ['keto', 'kosher', 'picante']
            ],
            [
                'slug' => 'cafe-americano',
                'nombre' => 'Café americano',
                'categoria_id' => $categories['bebida'],
                'precio_centavos' => 2500,
                'descripcion' => 'Café estilo americano, con un sabor fuerte y amargo, ideal para despertar',
                'etiquetas' => ['organico']
            ],
            [
                'slug' => 'capuccino',
                'nombre' => 'Capuccino',
                'categoria_id' => $categories['bebida'],
                'precio_centavos' => 3000,
                'descripcion' => 'Café estilo capuccino, con un sabor suave y cremoso, ideal para comenzar el día',
                'etiquetas' => ['organico']
            ],
            [
                'slug' => 'panini',
                'nombre' => 'Panini',
                'categoria_id' => $categories['almuerzo'],
                'precio_centavos' => 4000,
                'descripcion' => 'Panini de claras de huevo con espinaca y aderezo de la casa',
                'etiquetas' => ['sin gluten', 'keto', 'kosher', 'picante']
            ],
            [
                'slug' => 'galleta-chocolate',
                'nombre' => 'Galleta de chocolate',
                'categoria_id' => $categories['postre'],
                'precio_centavos' => 2000,
                'descripcion' => 'Galleta de chocolate, como las de la abuela',
                'etiquetas' => ['organico', 'sin gluten', 'keto', 'vegano']
            ],
            [
                'slug' => 'galleta-arandanos',
                'nombre' => 'Galleta de arándanos',
                'categoria_id' => $categories['postre'],
                'precio_centavos' => 2000,
                'descripcion' => 'Galleta de arándanos, como las de la abuela',
                'etiquetas' => ['organico', 'sin gluten', 'keto', 'vegano']
            ],
            [
                'slug' => 'pay-limon',
                'nombre' => 'Pay de limón',
                'categoria_id' => $categories['postre'],
                'precio_centavos' => 3500,
                'descripcion' => 'Delicioso pay de limón casero, con una base de galleta y un relleno cremoso de limón',
                'etiquetas' => ['organico', 'sin gluten', 'keto']
            ],
            [
                'slug' => 'te-chai',
                'nombre' => 'Te chai',
                'categoria_id' => $categories['bebida'],
                'precio_centavos' => 3500,
                'descripcion' => 'Te chai, con un sabor fuerte y aromático, ideal para relajarse',
                'etiquetas' => ['organico', 'keto']
            ],
        ];

        return $data;
    }
}
