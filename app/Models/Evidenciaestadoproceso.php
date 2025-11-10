<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evidenciaestadoproceso extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'estadoproceso_id',
        'ruta',
    ];

    public function estadoproceso()
    {
        return $this->belongsTo(Estadoproceso::class);
    }
}
