<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->foreignId('categoria_id')->after('categoria')->nullable()->constrained('categorias', 'id');
        });

        $this->fillCategories();
        $this->updateCategoriaId();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropColumn('categoria_id');
        });
    }

    protected function fillCategories()
    {
        $categories = DB::table('productos')
            ->select('categoria')
            ->distinct()
            ->get()
            ->pluck('categoria');

        $categoriesData = [];
        foreach ($categories as $cat) {
            $categoriesData[] = [
                'nombre' => $cat,
                'slug' => Str::slug($cat, '-'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('categorias')->upsert($categoriesData, ['slug'], ['nombre', 'updated_at']);
    }

    protected function updateCategoriaId()
    {
        $categories = DB::table('categorias')->select(['id', 'nombre'])->get();
        foreach ($categories as $cat) {
            DB::table('productos')
                ->where('categoria', $cat->nombre)
                ->update(['categoria_id' => $cat->id]);
        }
    }
};
