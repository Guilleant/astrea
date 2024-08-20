<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Habitacion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $fillable = [
        'descripcion',
        'inmueble_id',
        'likes',
        'precio'
    ];

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class, 'inmueble_id');
    }

    public function caracteristicas()
    {
        return $this->hasMany(Caracteristicasinmueblehabitacion::class, 'habitacion_id');
    }

    public function getInmuebleDescripcionAttribute()
    {
        return $this->inmueble->descripcion ?? 'N/A';
    }

    public function galeria()
    {
        return $this->hasMany(Galeria::class);
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class, 'habitacion_id');
    }

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class, 'habitacion_id');
    }

    public function movilidades()
    {
        return $this->hasMany(Movilidad::class, 'inmueble_id');
    }

    public function propietario()
    {
        return $this->hasOneThrough(Propietarioarrendatario::class, Inmueble::class, 'id', 'id', 'inmueble_id', 'propietarioarrendatario_id');
    }
}
