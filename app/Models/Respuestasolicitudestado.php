<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Respuestasolicitudestado extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'respuestasolicitud_id',
        'estado',
        'user_id',
    ];

    public function respuestasolicitud()
    {
        return $this->belongsTo(Respuestasolicitud::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
