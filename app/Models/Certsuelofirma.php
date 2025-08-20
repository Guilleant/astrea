<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certsuelofirma extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipoSolicitud_id',
        'firmaAutorizada_id',
    ];

    public function firmaAutorizada()
    {
        return $this->belongsTo(Firmaautorizada::class, 'firmaAutorizada_id');
    }

    public function tipoSolicitud()
    {
        return $this->belongsTo(Tiposolicitud::class, 'tipoSolicitud_id');
    }
}
