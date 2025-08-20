<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Predio extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'ref_larga',
        'ref_corta',
        'matricula',
        'direccion',
        'destino_id',
        'estrato',
    ];

    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }
}
