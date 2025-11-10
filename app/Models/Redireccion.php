<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Redireccion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'proceso_id',
        'dependencia_id',
        'user_id',
        'observacion',
    ];

    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }

    public function dependencia()
    {
        return $this->belongsTo(Dependencia::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
