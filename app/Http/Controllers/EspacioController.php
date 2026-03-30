<?php

namespace App\Http\Controllers;

use App\Models\EspacioMunicipal;
use Illuminate\Http\Request;

class EspacioController extends Controller
{
    public function index()
    {
        $espacios = EspacioMunicipal::all();
        return view('espacios.index', compact('espacios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:150',
            'zona' => 'nullable|string|max:100',
            'tipo' => 'nullable|string|max:50',
        ]);

        EspacioMunicipal::create($request->all());

        return redirect()->route('espacios.index')->with('success', 'Espacio creado');
    }

    public function edit($id)
    {
        $espacio = EspacioMunicipal::findOrFail($id);
        return response()->json($espacio);
    }

    public function update(Request $request, $id)
    {
        $espacio = EspacioMunicipal::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:150',
            'zona' => 'nullable|string|max:100',
            'tipo' => 'nullable|string|max:50',
            'estado' => 'boolean',
        ]);

        $espacio->update($request->all());

        return redirect()->route('espacios.index')->with('success', 'Espacio actualizado');
    }

    public function destroy($id)
    {
        $espacio = EspacioMunicipal::findOrFail($id);
        $espacio->delete();
        return redirect()->route('espacios.index')->with('success', 'Espacio eliminado');
    }
}