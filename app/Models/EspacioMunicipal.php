<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EspacioMunicipal extends Model
{
    use HasFactory;

    protected $table = 'espacios_municipales';
    protected $primaryKey = 'id_espacio';
    public $timestamps = false;

    protected $fillable = ['nombre', 'direccion', 'zona', 'tipo', 'estado'];

    public function sectores()
    {
        return $this->hasMany(Sector::class, 'id_espacio');
    }
}