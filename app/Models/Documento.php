<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'nombreDocumento',
        'abreviaturaDocumento',
        'descripcionDocumento',
    ];

    public function documentostiposolicitud()
    {
        return $this->hasMany(Documentotiposolicitud::class, 'documento_id');
    }
}
