<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class contratoinmueble extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'contratoinmueble';
    protected $primaryKey = 'id';
    protected $fillable = [
        'habitacion_id',
        'arrendatario_id',
        'arrendador_id',
        'fechainicio',
        'fechafin',
        'valorcanon',
        'valoradministracion',
        'fiador_id',
    ];

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class);
    }
}
