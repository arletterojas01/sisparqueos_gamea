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

    protected $fillable = ['numero', 'id_sector', 'tipo', 'estado'];

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'id_sector');
    }

    public function ticketActivo()
    {
        return $this->hasOne(Ticket::class, 'id_parqueo')->where('estado', 'activo');
    }
}