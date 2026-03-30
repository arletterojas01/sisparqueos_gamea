<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';
    protected $primaryKey = 'id_vehiculo';
    public $timestamps = false;

    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'color',
        'tipo',
        'id_usuario'
    ];

    /**
     * Relación con Usuario
     * Un vehículo pertenece a un usuario (funcionario)
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    /**
     * Relación con Tickets
     * Un vehículo puede tener muchos tickets (historial de ingresos/salidas)
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'id_vehiculo');
    }

    /**
     * Relación con Ticket Activo
     * Obtiene el ticket activo actual del vehículo (si está dentro del parqueo)
     */
    public function ticketActivo()
    {
        return $this->hasOne(Ticket::class, 'id_vehiculo')
                    ->where('estado', 'activo')
                    ->latest('hora_entrada');
    }

    /**
     * Verificar si el vehículo está actualmente dentro del parqueo
     */
    public function isDentro()
    {
        return $this->ticketActivo !== null;
    }

    /**
     * Obtener el parqueo donde está estacionado actualmente
     */
    public function getParqueoActualAttribute()
    {
        if ($this->ticketActivo && $this->ticketActivo->parqueo) {
            return $this->ticketActivo->parqueo;
        }
        return null;
    }

    /**
     * Obtener el nombre completo del propietario
     */
    public function getPropietarioAttribute()
    {
        return $this->usuario ? $this->usuario->nombre . ' ' . $this->usuario->apellido : 'Sin asignar';
    }

    /**
     * Obtener la información completa del vehículo
     */
    public function getInfoCompletaAttribute()
    {
        return "{$this->placa} - {$this->marca} {$this->modelo} ({$this->color})";
    }
}