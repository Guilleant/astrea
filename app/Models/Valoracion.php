<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Valoracion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'tipovaloracion_id',
        'descripcion',
        'valoracion',
        'habitacion_id',
    ];

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class);
    }

    public function tipovaloracion()
    {
        return $this->belongsTo(Tipovaloracion::class);
    }
}
