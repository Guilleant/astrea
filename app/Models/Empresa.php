<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'id',
        'nombre',
        'direccion',
        'telefono',
        'ciudad_id',
    ];

    /**
     * Get the ciudad that owns the Empresa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ciudad(): BelongsTo
    {
        return $this->belongsTo(RegionDepartamentoMunicipio::class, 'ciudad_id');
    }

    public function userempresa(): HasMany
    {
        return $this->hasMany(UserEmpresa::class, 'empresa_id', 'local_key');
    }
}

