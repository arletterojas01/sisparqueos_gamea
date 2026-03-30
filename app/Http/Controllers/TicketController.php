<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Vehiculo;
use App\Models\Parqueo;
use App\Models\Tarifa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['vehiculo', 'parqueo.sector.espacioMunicipal', 'tarifa'])
            ->orderBy('hora_entrada', 'desc')
            ->paginate(15);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $vehiculos = Vehiculo::all();
        $parqueosDisponibles = Parqueo::where('estado', 'disponible')
            ->with('sector.espacioMunicipal')
            ->get();
        $tarifas = Tarifa::all();
        return view('tickets.create', compact('vehiculos', 'parqueosDisponibles', 'tarifas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'id_parqueo' => 'required|exists:parqueos,id_parqueo',
            'id_tarifa' => 'required|exists:tarifas,id_tarifa',
        ]);

        DB::transaction(function () use ($request) {
            $parqueo = Parqueo::findOrFail($request->id_parqueo);
            
            Ticket::create([
                'id_vehiculo' => $request->id_vehiculo,
                'id_parqueo' => $request->id_parqueo,
                'id_tarifa' => $request->id_tarifa,
                'hora_entrada' => now(),
                'estado' => 'activo',
            ]);
            
            $parqueo->update(['estado' => 'ocupado']);
        });

        return redirect()->route('tickets.index')->with('success', 'Ingreso registrado');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['vehiculo', 'parqueo.sector.espacioMunicipal', 'tarifa']);
        return view('tickets.show', compact('ticket'));
    }

    public function registrarSalida(Ticket $ticket)
    {
        if ($ticket->estado !== 'activo') {
            return redirect()->route('tickets.index')->with('error', 'Este ticket ya fue cerrado');
        }

        DB::transaction(function () use ($ticket) {
            $ticket->update([
                'hora_salida' => now(),
                'estado' => 'finalizado',
            ]);
            $ticket->parqueo->update(['estado' => 'disponible']);
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Salida registrada');
    }
}