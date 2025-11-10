<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entidad extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'nit',
        'nombre',
        'direccion',
        'telefono',
        'email',
    ];

    public function procesos()
    {
        return $this->hasMany(Demandante::class);
    }
}
