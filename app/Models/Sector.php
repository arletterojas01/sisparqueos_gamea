<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    use HasFactory;

    protected $table = 'sectores';
    protected $primaryKey = 'id_sector';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'id_espacio'];

    public function espacioMunicipal()
    {
        return $this->belongsTo(EspacioMunicipal::class, 'id_espacio');
    }

    public function parqueos()
    {
        return $this->hasMany(Parqueo::class, 'id_sector');
    }
}