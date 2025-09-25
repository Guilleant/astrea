<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Respuestasolicitudrecibo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'solicitudrecibo_id',
        'estado',
        'observaciones',
        'ruta',
        'user_id',
    ];

    public function solicitudrecibo()
    {
        return $this->belongsTo(Solicitudrecibo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
