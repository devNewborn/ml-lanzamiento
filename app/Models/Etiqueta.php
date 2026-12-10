<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable('slug', 'nombre')]
class Etiqueta extends Model
{
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class);
    }
}
