<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cuentapropietario extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'propietarioarrendatario_id',
        'numerocuentabancaria',
        'banco_id',
        'activa'
    ];

    public function propietarioarrendatario()
    {
        return $this->belongsTo(Propietarioarrendatario::class);
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class);
    }
}
