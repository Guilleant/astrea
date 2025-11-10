<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Valor extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'tipovalor_id',
        'valor',
    ];

    public function tipovalor()
    {
        return $this->belongsTo(Tipovalor::class);
    }

    public function procesoclases()
    {
        return $this->hasMany(Proceso::class, 'clase_id');
    }

    public function procesodespachos()
    {
        return $this->hasMany(Proceso::class, 'despacho_id');
    }

    public function procesosestados()
    {
        return $this->hasMany(Proceso::class, 'estado_id');
    }

    public function tipodocumentoabogados()
    {
        return $this->hasMany(Abogado::class, 'tipodocumento_id');
    }

    public function tipodocumentodemandantess()
    {
        return $this->hasMany(Abogado::class, 'tipodocumento_id');
    }
}
