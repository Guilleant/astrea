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
        'cuadroUso_id',
        'requerimientos',
        'notaAdicional',
        'firmaSecretario',
        'firmaElabora',
        'firmaAprueba',
    ];
}
