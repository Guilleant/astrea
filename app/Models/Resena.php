<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resena extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'resenas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'estrellas',
        'descripcion',
        'inmueble_id',
        'habitacion_id',
        'propietarioarrendatario_id'
    ];
    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class, 'inmueble_id');
    }
    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }
    public function propietarioarrendatario()
    {
        return $this->belongsTo(Propietarioarrendatario::class, 'propietarioarrendatario_id');
    }
}
