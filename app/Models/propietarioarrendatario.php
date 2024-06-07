<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class propietarioarrendatario extends Model
{
    use HasFactory;
    use SoftDeletes;
protected $table = "propietarioarrendatarios";
    protected $primaryKey = "id";
    protected $fillable = [

        'tipoidentificacion_id',
        'tipoidentificacion_id',
        'razonsocial',
        'direccion',
        'telefono',
        'email',
        'grupo_id'

    ];

    public function inmuebles()
    {
        return $this->hasMany(Inmueble::class, 'propietarioarrendatario_id');
    }
}
