<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Habitacion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'habitacions';
    protected $primaryKey = 'id';
    protected $fillable = [
        'descripcion',
        'inmueble_id',
        'likes'
    ];

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class, 'inmueble_id');
    }
   
    public function caracteristicas()
    {
        return $this->hasMany(CaracteristicasInmuebleHabitacion::class, 'habitacion_id');
    }

    public function getInmuebleDescripcionAttribute()
    {
        return $this->inmueble->descripcion ?? 'N/A';
    }

    public function galerias()
    {
        return $this->hasMany(Galeria::class );
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class, 'habitacion_id');
    }

 

}
