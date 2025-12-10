<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SoporteTecnico;
use Illuminate\Support\Facades\Auth;

class SoporteTecnicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $soporteTecnico = SoporteTecnico::where('user_id', Auth::id())->get();
        return view('soporteTecnico.index', compact('soporteTecnico'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('soporteTecnico.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'titulo' => 'required',
    ]);

    // Guardar ticket en la BD
    $sorpoteTecnico = SoporteTecnico::create([
        'user_id' => Auth::id(),
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
    ]);

    return redirect()->route('soporteTecnico.index')
        ->with('success', 'Ticket creado correctamente.');

    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $soporteTecnico = SoporteTecnico::findOrFail($id);
        return view('soporteTecnico.edit', compact('soporteTecnico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $soporteTecnico = SoporteTecnico::findOrFail($id);

        $request->validate([
            'titulo' => 'required',
        ]);

        $soporteTecnico->update($request->all());

        return redirect()->route('soporteTecnico.index')->with('success', 'ticket actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $soporteTecnico = SoporteTecnico::findOrFail($id);
        $soporteTecnico->delete();

        return redirect()->route('soporteTecnico.index')->with('success', 'Ticket eliminado.');
    }
}
