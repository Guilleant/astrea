<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grupo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'grupo_id',
    ];

    public function grupopadre()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function subgrupos()
    {
        return $this->hasMany(Grupo::class);
    }

    public function personasexternas()
    {
        return $this->hasMany(Propietarioarrendatario::class);
    }
}
