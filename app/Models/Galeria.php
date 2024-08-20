<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Galeria extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'galerias';
    protected $primaryKey = 'id';
    protected $fillable = [
        'inmueble_id',
        'habitacion_id',
        'rutafoto',
        'descripcion',
        'retribucion',
    ];

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class, 'inmueble_id');
    }

    public function ciudad()
    {
        return $this->belongsTo(RegionDepartamentoMunicipio::class, 'ciudad_id');
    }
}
