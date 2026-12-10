<?php

namespace Database\Seeders;

use App\Models\Etiqueta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EtiquetaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tagsData = $this->getData();
        Etiqueta::upsert($tagsData, ['slug'], ['nombre']);
    }

    protected function getData()
    {
        return [
            ['slug' => Str::slug('vegano'), 'nombre' => 'vegano',],
            ['slug' => Str::slug('sin gluten'), 'nombre' => 'sin gluten',],
            ['slug' => Str::slug('picante'), 'nombre' => 'picante',],
            ['slug' => Str::slug('keto'), 'nombre' => 'keto',],
            ['slug' => Str::slug('kosher'), 'nombre' => 'kosher',],
            ['slug' => Str::slug('orgánico'), 'nombre' => 'orgánico',],
        ];
    }
}
