<?php

namespace App\Http\Controllers;

use App\Models\Parqueo;
use App\Models\Ticket;
use App\Models\Vehiculo;
use App\Models\EspacioMunicipal;
use App\Models\Sector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Datos del usuario
        $usuarioNombre = Auth::user()->nombre . ' ' . Auth::user()->apellido;
        
        // Estadísticas de parqueos
        $totalParqueos = Parqueo::count();
        $disponibles = Parqueo::where('estado', 'disponible')->count();
        $ocupados = Parqueo::where('estado', 'ocupado')->count();
        $vehiculosDentro = Ticket::where('estado', 'activo')->count();
        $porcentajeOcupacion = $totalParqueos > 0 ? round(($ocupados / $totalParqueos) * 100) : 0;
        
        // Datos del día
        $ingresosHoy = Ticket::whereDate('hora_entrada', today())->count();
        $salidasHoy = Ticket::whereDate('hora_salida', today())->count();
        
        $recaudadoHoy = Ticket::whereDate('hora_salida', today())
            ->where('estado', 'finalizado')
            ->join('tarifas', 'tickets.id_tarifa', '=', 'tarifas.id_tarifa')
            ->select(DB::raw('SUM(tarifas.precio_hora * CEIL(TIMESTAMPDIFF(MINUTE, tickets.hora_entrada, tickets.hora_salida) / 60)) as total'))
            ->value('total') ?? 0;
        
        // Actividad reciente
        $ticketsRecientes = Ticket::with(['vehiculo', 'parqueo.sector'])
            ->orderBy('hora_entrada', 'desc')
            ->limit(10)
            ->get();
        
        $actividadReciente = [];
        foreach ($ticketsRecientes as $ticket) {
            $actividadReciente[] = [
                'placa' => $ticket->vehiculo->placa ?? 'N/A',
                'vehiculo' => ($ticket->vehiculo->marca ?? '') . ' ' . ($ticket->vehiculo->modelo ?? ''),
                'espacio' => $ticket->parqueo->numero ?? 'N/A',
                'ingreso' => $ticket->hora_entrada ? $ticket->hora_entrada->format('d/m/Y H:i') : 'N/A',
                'estado' => $ticket->estado == 'activo' ? 'Activo' : 'Finalizado'
            ];
        }
        
        // Todos los parqueos con sus sectores y tickets activos
        $parqueos = Parqueo::with(['sector', 'ticketActivo.vehiculo'])->get();
        
        return view('dashboard', compact(
            'usuarioNombre', 
            'totalParqueos', 
            'disponibles', 
            'ocupados', 
            'vehiculosDentro', 
            'porcentajeOcupacion', 
            'ingresosHoy', 
            'salidasHoy',
            'recaudadoHoy', 
            'actividadReciente', 
            'parqueos'
        ));
    }
}