<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estadoproceso extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'proceso_id',
        'estado_id',
        'user_id',
        'observacion',
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evidencias()
    {
        return $this->hasMany(Evidenciaestadoproceso::class);
    }
}
