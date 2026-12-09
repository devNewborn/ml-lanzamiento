<?php

namespace App\Enums;

enum Categories: string
{
    case ALMUERZO = 'almuerzo';
    case BEBIDA = 'bebida';
    case POSTRE = 'postre';

    public function label()
    {
        return ucfirst($this->value);
    }
}
