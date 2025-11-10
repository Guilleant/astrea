<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Abogado extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'dependencia_id',
        'user_id',
        'tipodocumento_id',
        'numeroidentificacion',
        'telefono',
    ];

    public function dependencia()
    {
        return $this->belongsTo(Dependencia::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tipodocumento()
    {
        return $this->belongsTo(Valor::class, 'tipodocumento_id');
    }

    public function procesos()
    {
        return $this->hasMany(Proceso::class);
    }
}
