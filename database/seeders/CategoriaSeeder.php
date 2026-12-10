<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesData = $this->getData();
        Categoria::upsert($categoriesData, ['slug'], ['nombre']);
    }

    protected function getData()
    {
        $categories = ['Almuerzo', 'Bebida', 'Postre'];
        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'slug' => Str::slug($category),
                'nombre' => $category,
            ];
        }
        return $data;
    }
}
