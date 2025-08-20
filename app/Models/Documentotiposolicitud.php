<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documentotiposolicitud extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'documento_id',
        'tiposolicitud_id',
        'activoSN',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'documento_id');
    }

    public function tiposolicitud()
    {
        return $this->belongsTo(Tiposolicitud::class, 'tiposolicitud_id');
    }
}
