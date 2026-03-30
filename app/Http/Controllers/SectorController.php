<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use App\Models\EspacioMunicipal;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index()
    {
        $sectores = Sector::with('espacioMunicipal')->get();
        $espacios = EspacioMunicipal::where('estado', true)->get();
        return view('sectores.index', compact('sectores', 'espacios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string|max:100',
            'id_espacio' => 'required|exists:espacios_municipales,id_espacio',
        ]);

        Sector::create($request->all());

        return redirect()->route('sectores.index')->with('success', 'Sector creado');
    }

    public function edit($id)
    {
        $sector = Sector::with('espacioMunicipal')->findOrFail($id);
        return response()->json($sector);
    }

    public function update(Request $request, $id)
    {
        $sector = Sector::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string|max:100',
            'id_espacio' => 'required|exists:espacios_municipales,id_espacio',
        ]);

        $sector->update($request->all());

        return redirect()->route('sectores.index')->with('success', 'Sector actualizado');
    }

    public function destroy($id)
    {
        $sector = Sector::findOrFail($id);
        $sector->delete();
        return redirect()->route('sectores.index')->with('success', 'Sector eliminado');
    }
}