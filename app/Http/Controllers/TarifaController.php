<?php

namespace App\Http\Controllers;

use App\Models\Tarifa;
use Illuminate\Http\Request;

class TarifaController extends Controller
{
    public function index()
    {
        $tarifas = Tarifa::all();
        return view('tarifas.index', compact('tarifas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_vehiculo' => 'required|string|max:30',
            'precio_hora' => 'required|numeric|min:0',
            'precio_fraccion' => 'nullable|numeric|min:0',
        ]);

        Tarifa::create($request->all());

        return redirect()->route('tarifas.index')->with('success', 'Tarifa creada');
    }

    public function edit($id)
    {
        $tarifa = Tarifa::findOrFail($id);
        return response()->json($tarifa);
    }

    public function update(Request $request, $id)
    {
        $tarifa = Tarifa::findOrFail($id);
        
        $request->validate([
            'tipo_vehiculo' => 'required|string|max:30',
            'precio_hora' => 'required|numeric|min:0',
            'precio_fraccion' => 'nullable|numeric|min:0',
        ]);

        $tarifa->update($request->all());

        return redirect()->route('tarifas.index')->with('success', 'Tarifa actualizada');
    }

    public function destroy($id)
    {
        $tarifa = Tarifa::findOrFail($id);
        $tarifa->delete();
        return redirect()->route('tarifas.index')->with('success', 'Tarifa eliminada');
    }
}