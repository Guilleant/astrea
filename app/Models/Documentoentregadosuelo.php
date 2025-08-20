<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documentoentregadosuelo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'suelo_id',
        'rutaDocumentoEntregado',
    ];

    public function suelo()
    {
        return $this->belongsTo(Suelo::class, 'suelo_id');
    }
}
