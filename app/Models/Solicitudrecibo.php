<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitudrecibo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipoSolicitud',
        'solicitante_id',
        'telefonoNotificacion',
        'correoNotificacion',
        'observaciones',
    ];

    public function solicitante()
    {
        return $this->belongsTo(Solicitante::class);
    }

    public function respuesta()
    {
        return $this->hasOne(Respuestasolicitudrecibo::class);
    }
}
