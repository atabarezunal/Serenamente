<?php

namespace App\Http\Controllers;

use App\Models\RecordatorioMedico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        RecordatorioMedico::create([
            'user_id' => Auth::id(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'tipo' => $request->tipo,
        ]);

        return redirect()->route('recordatorios.index')->with('success', 'Recordatorio creado correctamente.');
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
}
