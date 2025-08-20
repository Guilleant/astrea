<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cuadrouso extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'vigencia_id',
        'ficha_id',
        'tratamiento_id',
        'area_id',
        'permitidos',
        'condicionados',
        'altoImpacto',
    ];

    public function vigencia()
    {
        return $this->belongsTo(Vigencia::class);
    }

    public function ficha()
    {
        return $this->belongsTo(Ficha::class);
    }

    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
