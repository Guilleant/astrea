<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ficha extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'nombreFicha',
        'descripcion',
    ];

    public function cuadrousos()
    {
        return $this->hasMany(Cuadrouso::class);
    }
}
