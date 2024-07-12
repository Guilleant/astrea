<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ciudad extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = "id";
    protected $table = "regiondepartamentomunicipios";

    protected $fillable = [
        'nombre'
    ];

    public function inmuebles()
    {
        return $this->hasMany(Inmueble::class, 'ciudad_id');
    }


    public function galeria()
    {
        return $this->hasMany(Galeria::class);
    }

    public function habitaciones()
    {
        return $this->hasManyThrough(Habitacion::class, Inmueble::class, 'ciudad_id', 'inmueble_id', 'id', 'id');
    }
}
