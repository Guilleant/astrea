<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tiposolicitud extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'nombreTipoSolicitud',
        'descripcionTipoSolicitud'
    ];

    public function certsuelofirmas()
    {
        return $this->hasMany(Certsuelofirma::class, 'tipoSolicitud_id');
    }

    public function documentostiposolicitud()
    {
        return $this->hasMany(Documentotiposolicitud::class, 'tiposolicitud_id');
    }
}
