<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caracteristica extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'caracteristicas_inmueble_habitacion', 'caracteristica_id', 'habitacion_id');
    }

    public function inmuebles()
    {
        return $this->belongsToMany(Inmueble::class, 'caracteristicas_inmueble_habitacion', 'caracteristica_id', 'inmueble_id');
    }

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class, 'inmueble_id');
    }

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function caracteristicasInmuebleHabitacion()
    {
        return $this->hasMany(CaracteristicasInmuebleHabitacion::class);
    }
}
