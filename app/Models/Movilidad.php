<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movilidad extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'inmueble_id',
        'tipomovilidad_id',
        'descripcion',
        'ubicaciongps',
    ];

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class);
    }

    public function tipomovilidad()
    {
        return $this->belongsTo(Tipomovilidad::class);
    }
}
