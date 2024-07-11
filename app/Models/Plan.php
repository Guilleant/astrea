<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'nombre',
        'descripcion',
        'valor15dias',
        'valormes',
        'minhabitaciones',
        'maxhabitaciones',
        'retomar',
    ];

    public function pautas()
    {
        return $this->hasMany(Pauta::class, 'plan_id');
    }
}
