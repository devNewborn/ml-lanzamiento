<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('categoria');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('categoria', 200)->after('nombre')->index();
        });
        $this->setCategoryNames();
    }

    protected function setCategoryNames()
    {
        $categories = DB::table('categorias')->select(['id', 'nombre'])->get();
        foreach ($categories as $cat) {
            DB::table('productos')
                ->where('categoria_id', $cat->id)
                ->update(['categoria' => $cat->nombre]);
        }
    }
};
