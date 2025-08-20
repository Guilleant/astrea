<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Establecimientoevento extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'razonSocial_Evento',
        'tipoidentificacion_id',
        'identificacionRepresentante',
        'nombreRepresentante',
        'direccionEstablecimiento_Evento',
    ];

    public function tipoidentificacion()
    {
        return $this->belongsTo(Tipoidentificacion::class);
    }
}
