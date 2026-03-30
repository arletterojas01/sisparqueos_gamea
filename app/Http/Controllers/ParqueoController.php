<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parqueo extends Model
{
    use HasFactory;

    protected $table = 'parqueos';
    protected $primaryKey = 'id_parqueo';
    public $timestamps = false;

    protected $fillable = [
        'numero',
        'id_sector',
        'tipo',
        'estado'
    ];

    /**
     * Relación con Sector
     * Un parqueo pertenece a un sector
     */
    public function sector()
    {
        return $this->belongsTo(Sector::class, 'id_sector');
    }

    /**
     * Relación con Tickets
     * Un parqueo puede tener muchos tickets (historial)
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'id_parqueo');
    }

    /**
     * Relación con Ticket Activo
     * Obtiene el ticket activo actual en este parqueo
     */
    public function ticketActivo()
    {
        return $this->hasOne(Ticket::class, 'id_parqueo')
                    ->where('estado', 'activo')
                    ->latest('hora_entrada');
    }

    /**
     * Verificar si el parqueo está disponible
     */
    public function isDisponible()
    {
        return $this->estado === 'disponible';
    }

    /**
     * Verificar si el parqueo está ocupado
     */
    public function isOcupado()
    {
        return $this->estado === 'ocupado';
    }

    /**
     * Obtener el vehículo actualmente estacionado
     */
    public function getVehiculoActualAttribute()
    {
        if ($this->ticketActivo && $this->ticketActivo->vehiculo) {
            return $this->ticketActivo->vehiculo;
        }
        return null;
    }

    /**
     * Obtener la placa del vehículo actual
     */
    public function getPlacaActualAttribute()
    {
        $vehiculo = $this->getVehiculoActualAttribute();
        return $vehiculo ? $vehiculo->placa : null;
    }
}