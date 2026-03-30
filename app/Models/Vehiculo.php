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

    protected $fillable = ['placa', 'marca', 'modelo', 'color', 'tipo', 'id_usuario'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'id_vehiculo');
    }
}