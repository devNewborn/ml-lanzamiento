<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

enum EstadoLanzamiento: string
{
    case PENDIENTE = 'pendiente';
    case HOY = 'hoy';
    case LANZADO = 'lanzado';
    case INVALIDA = 'invalida';
}

class LanzamientoController extends Controller
{
    const STATUS_PENDING = 'pendiente';
    const STATUS_TODAY = 'hoy';
    const STATUS_RELEASED = 'lanzado';
    const STATUS_INVALID = 'invalida';


    public function index()
    {
        $daysLeftData = $this->calcDaysLeft();
        $state = $daysLeftData['state'];
        $releaseDate = config('lanzamiento.fecha');
        $message = 'Faltan ' . $daysLeftData['daysLeft'] . ' días';
        if ($state === EstadoLanzamiento::PENDIENTE->value && $daysLeftData['daysLeft'] === 1) {
            $message = 'Falta ' . $daysLeftData['daysLeft'] . ' día';
        } else if ($state === EstadoLanzamiento::HOY->value) {
            $message = 'Hoy Lanzamos!!';
        } else if ($state === EstadoLanzamiento::LANZADO->value) {
            $message = 'El producto ya ha sido lanzado';
        } else if ($state === EstadoLanzamiento::INVALIDA->value) {
            $releaseDate = '--';
            $message = 'El producto no tiene una fecha válida';
        }
        return view('lanzamiento', ['message' => $message, 'releaseDate' => $releaseDate]);
    }

    public function state()
    {
        $daysLeftData = $this->calcDaysLeft();
        $data = ['dias_restantes' => $daysLeftData['daysLeft'], 'estado' => $daysLeftData['state']];
        return response()->json($data, 200);
    }

    private function calcDaysLeft()
    {
        $currentDate = Carbon::now()->startOfDay();
        $daysLeft = 0;
        $state = EstadoLanzamiento::PENDIENTE->value;
        try {
            $releaseDateString = config('lanzamiento.fecha');
            if (blank($releaseDateString)) {
                throw new \Carbon\Exceptions\InvalidFormatException('Fecha de lanzamiento no configurada');
            }
            $releaseDate = new Carbon($releaseDateString);
            $releaseDate->startOfDay();
            $daysLeft = (int)floor($currentDate->diffInDays($releaseDate));
            if ($daysLeft === 0) {
                $state = EstadoLanzamiento::HOY->value;
            } else if ($daysLeft < 0) {
                $state = EstadoLanzamiento::LANZADO->value;
                $daysLeft = 0;
            }
        } catch (\Carbon\Exceptions\InvalidFormatException $e) {
            $state = EstadoLanzamiento::INVALIDA->value;
            $daysLeft = null;
            Log::error('Fecha de lanzamiento invalida', ['exception' => $e]);
        }
        return [
            'daysLeft' => $daysLeft,
            'state' => $state,
        ];
    }
}
