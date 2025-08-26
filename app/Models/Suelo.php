<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suelo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipoSolicitud',
        'establecimientoEvento_id',
        'solicitante_id',
        'predio_id',
        'telefonoNotificacion',
        'correoNotificacion',
        'objetivo',
        'pretenciones',
    ];

    public function solicitante()
    {
        return $this->belongsTo(Solicitante::class, 'solicitante_id');
    }

    public function establecimientoEvento()
    {
        return $this->belongsTo(Establecimientoevento::class, 'establecimientoEvento_id');
    }

    public function predio()
    {
        return $this->belongsTo(Predio::class, 'predio_id');
    }

    public function documentosEntregados()
    {
        return $this->hasMany(Documentoentregadosuelo::class, 'suelo_id');
    }

    public function respuesta()
    {
        return $this->hasOne(Respuestasolicitud::class, 'suelo_id');
    }
}
