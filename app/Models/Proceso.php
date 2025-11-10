<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proceso extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'dependencia_id',
        'fechaproceso',
        'numeroproceso',
        'link',
        'diasrespuesta',
        'clase_id',
        'link',
        'diasrespuesta',
        'despacho_id',
        'abogado_id',
        'demandante_id',
        'concepto',
        'estado_id',
        'monto',
        'cerrado',
    ];

    public function dependencia()
    {
        return $this->belongsTo(Dependencia::class);
    }

    public function clase()
    {
        return $this->belongsTo(Valor::class, 'clase_id');
    }

    public function despacho()
    {
        return $this->belongsTo(Valor::class, 'despacho_id');
    }

    public function abogado()
    {
        return $this->belongsTo(Abogado::class);
    }

    public function demandante()
    {
        return $this->belongsTo(Demandante::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }

    public function redireccions()
    {
        return $this->hasMany(Redireccion::class);
    }

    public function estadoprocesos()
    {
        return $this->hasMany(Estadoproceso::class);
    }
    // public function audiencias()
    // {
    //     return $this->hasMany(Audiencia::class);
    // }

    // public function radicados()
    // {
    //     return $this->hasMany(Radicado::class);
    // }

    // public function actuaciones()
    // {
    //     return $this->hasMany(Actuacion::class);
    // }



}
