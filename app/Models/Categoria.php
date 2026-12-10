<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable('slug', 'nombre')]
class Categoria extends Model
{

    protected function label(): Attribute
    {
        return Attribute::make(
            get: fn() => ucfirst($this->nombre)
        );
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}
