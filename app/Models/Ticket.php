<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';
    protected $primaryKey = 'id_ticket';
    public $timestamps = false;

    protected $fillable = ['id_vehiculo', 'id_parqueo', 'id_tarifa', 'hora_entrada', 'hora_salida', 'estado'];

    protected $casts = [
        'hora_entrada' => 'datetime',
        'hora_salida' => 'datetime',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo');
    }

    public function parqueo()
    {
        return $this->belongsTo(Parqueo::class, 'id_parqueo');
    }

    public function tarifa()
    {
        return $this->belongsTo(Tarifa::class, 'id_tarifa');
    }

    public function getTiempoPermanenciaAttribute()
    {
        if (!$this->hora_salida) return null;
        $diferencia = $this->hora_salida->diff($this->hora_entrada);
        return $diferencia->format('%h h %i min');
    }

    public function getTotalPagarAttribute()
    {
        if (!$this->hora_salida || !$this->tarifa) return null;
        $minutos = $this->hora_salida->diffInMinutes($this->hora_entrada);
        $horas = ceil($minutos / 60);
        return $horas * $this->tarifa->precio_hora;
    }
}