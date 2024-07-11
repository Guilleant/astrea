<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caracteristicasinmueblehabitacion extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'caracteristicainmueblehabitacions';
    protected $primaryKey = 'id';
    protected $fillable = [

        'inmueble_id',
        'habitacion_id',
        'caracteristica_id',
        'descripcion'

    ];


    public function inmuebles()
    {
        return $this->belongsToMany(Inmueble::class, 'inmueble_id');
    }

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function caracteristica()
    {
        return $this->belongsTo(Caracteristica::class, 'caracteristica_id');
    }
}
