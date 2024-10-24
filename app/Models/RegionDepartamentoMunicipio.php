<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    /**
     * Get all of the empresas for the RegionDepartamentoMunicipio
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function empresas(): HasMany
    {
        return $this->hasMany(Empresa::class, 'ciudad_id');
    }
}
