<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegionDepartamentoMunicipio extends Model
{
    use SoftDeletes;

    protected $table = 'regiondepartamentomunicipios';
    protected $dates = ['deleted_at'];

    public $fillable = [
        'region',
        'cod_dpto',
        'nombre_dpto',
        'cod_municipio',
        'nombre_municipio'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'region' => 'string',
        'cod_dpto' => 'integer',
        'nombre_dpto' => 'string',
        'cod_municipio' => 'integer',
        'nombre_municipio' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [];

    public function galeria()
    {
        return $this->hasOne(Galeria::class, 'ciudad_id');
    }

    public function inmuebles()
    {
        return $this->hasMany(Inmueble::class);
    }

    public function habitaciones()
    {
        return $this->hasManyThrough(Habitacion::class, Inmueble::class, 'ciudad_id', 'inmueble_id', 'id', 'id');
    }
}
