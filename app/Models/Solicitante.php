<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitante extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipoidentificacion_id',
        'nroIdentificacion',
        'nombreSolicitante',
        'ultimaDireccionSolicitante',
    ];

    public function tipoidentificacion()
    {
        return $this->belongsTo(Tipoidentificacion::class);
    }
}
