<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Respuestasolicitud extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'suelo_id',
        'establecimientoSN',
        'area_id',
        'actividadpot_id',
        'cuadrouso_id',
        'requerimientos',
        'notaAdicional',
        'firmaSecretario',
        'firmaElabora',
        'firmaAprueba',
        'estado',
        'nroconsignacion'
    ];

    public function suelo()
    {
        return $this->belongsTo(Suelo::class, 'suelo_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function actividad()
    {
        return $this->belongsTo(Actividadpot::class, 'actividadpot_id');
    }

    public function cuadro()
    {
        return $this->belongsTo(Cuadrouso::class, 'cuadrouso_id');
    }

    public function firmasecretario()
    {
        return $this->belongsTo(Firmaautorizada::class, 'firmaSecretario', 'id');
    }

    public function firmaelabora()
    {
        return $this->belongsTo(Firmaautorizada::class, 'firmaElabora', 'id');
    }

    public function firmaaprueba()
    {
        return $this->belongsTo(Firmaautorizada::class, 'firmaAprueba', 'id');
    }

    public function estadosrespuestasolicitud()
    {
        return $this->hasMany(Respuestasolicitudestado::class);
    }
}
