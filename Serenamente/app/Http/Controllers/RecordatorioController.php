<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recordatorio;
use App\Models\RecordatorioMedico;

class RecordatorioController extends Controller
{
    public function json()
    {
        $recordatorios = RecordatorioMedico::where('user_id', auth()->id())->get();

        $eventos = $recordatorios->map(function ($r) {
            return [
                'title' => $r->titulo,
                'start' => $r->fecha,
                'description' => $r->descripcion,
            ];
        });

        return response()->json($eventos);
    }
}
