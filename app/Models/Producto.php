<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Number;

#[Fillable('slug', 'nombre', 'categoria_id', 'precio_centavos', 'descripcion', 'disponible')]
// #[Table('Productos')]
class Producto extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope('available', function (Builder $builder) {
            $builder->where('disponible', '=', true);
        });
    }


    protected function precio(): Attribute
    {
        return Attribute::make(
            get: fn() => Number::currency(($this->precio_centavos / 100), 'MXN', 'es_MX', 2),
        );
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id', 'id');
    }

    public function etiquetas(): BelongsToMany
    {
        return $this->belongsToMany(Etiqueta::class);
    }
}
