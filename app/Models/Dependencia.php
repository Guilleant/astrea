<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dependencia extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'entidad_id',
        'user_id',
    ];

    public function entidad()
    {
        return $this->belongsTo(Entidad::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function abogados()
    {
        return $this->hasMany(Abogado::class);
    }

    public function procesos()
    {
        return $this->hasMany(Proceso::class);
    }

    public function redireccions()
    {
        return $this->hasMany(Redireccion::class);
    }
}
