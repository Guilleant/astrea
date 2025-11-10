<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Demandante extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipodocumento_id',
        'numeroidentificacion',
        'nombre',
        'telefono',
        'email',
    ];

    public function tipodocumento()
    {
        return $this->belongsTo(Valor::class, 'tipodocumento_id');
    }

    public function procesos()
    {
        return $this->hasMany(Proceso::class);
    }
}
