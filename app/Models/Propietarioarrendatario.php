<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Propietarioarrendatario extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipoidentificacion_id',
        'nroidentificacion',
        'razonsocial',
        'direccion',
        'telefono',
        'email',
        'tipo',
        'grupo_id',
        'user_id',
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class);
    }

    public function cuentaspropietario()
    {
        return $this->hasMany(Cuentapropietario::class);
    }
}
