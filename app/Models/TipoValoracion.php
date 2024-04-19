<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tipoValoracion extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $table = "tipovaloracions";
    protected $fillable = [
        'nombre',
        'descripcion'
    ];
}
