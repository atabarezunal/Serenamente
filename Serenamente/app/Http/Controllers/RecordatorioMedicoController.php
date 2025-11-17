<?php

namespace App\Http\Controllers;

use App\Models\RecordatorioMedico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\GoogleCalendarService;
use Google\Service\Calendar\Event;


class RecordatorioMedicoController extends Controller
{
    public function index()
    {
        $recordatorios = RecordatorioMedico::where('user_id', Auth::id())->get();
        return view('recordatorios.index', compact('recordatorios'));
    }

    public function create()
    {
        return view('recordatorios.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required',
        'fecha' => 'required|date',
        'hora' => 'required',
        'tipo' => 'required',
    ]);

    // 1️⃣ Guardar recordatorio en la BD
    $recordatorio = RecordatorioMedico::create([
        'user_id' => Auth::id(),
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'fecha' => $request->fecha,
        'hora' => $request->hora,
        'tipo' => $request->tipo,
    ]);

    // 2️⃣ Conectar Google Calendar del usuario
    $client = GoogleCalendarService::getClientForUser(Auth::id());

    if ($client) {
        \Log::info("Google Calendar disponible, creando evento...");

        $service = new \Google\Service\Calendar($client);

        // 3️⃣ Crear evento en Google Calendar
        $event = new Event([
            'summary'     => $recordatorio->titulo,
            'description' => $recordatorio->descripcion,
            'start' => [
                'dateTime' => $recordatorio->fecha . 'T' . $recordatorio->hora . ':00',
                'timeZone' => 'America/Bogota',
            ],
            'end' => [
                'dateTime' => $recordatorio->fecha . 'T' . $recordatorio->hora . ':00',
                'timeZone' => 'America/Bogota',
            ],
        ]);

        // INSERTAR EVENTO
        $service->events->insert('primary', $event);

    } else {
        \Log::warning("Usuario NO autenticado en Google.");
    }

    return redirect()->route('recordatorios.index')
        ->with('success', 'Recordatorio creado correctamente.');
}


    public function edit($id)
    {
        $recordatorio = RecordatorioMedico::findOrFail($id);
        return view('recordatorios.edit', compact('recordatorio'));
    }

    public function update(Request $request, $id)
    {
        $recordatorio = RecordatorioMedico::findOrFail($id);

        $request->validate([
            'titulo' => 'required',
            'fecha' => 'required|date',
            'hora' => 'required',
            'tipo' => 'required',
        ]);

        $recordatorio->update($request->all());

        return redirect()->route('recordatorios.index')->with('success', 'Recordatorio actualizado correctamente.');
    }

    public function destroy($id)
    {
        $recordatorio = RecordatorioMedico::findOrFail($id);
        $recordatorio->delete();

        return redirect()->route('recordatorios.index')->with('success', 'Recordatorio eliminado.');
    }
    
    public function json()
    {
        $recordatorios = RecordatorioMedico::where('user_id', Auth::id())->get();
    
        // Convertir formato para FullCalendar
        $eventos = $recordatorios->map(function ($r) {
            return [
                'id'    => $r->id,
                'title' => $r->titulo,
                'start' => $r->fecha . 'T' . $r->hora,
            ];
        });
    
        return response()->json($eventos);
    }
}


