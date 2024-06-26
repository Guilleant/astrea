<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Inmueble extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = "id";
    protected $table = "inmuebles";

    protected $fillable = [
        'propietarioarrendatario_id',
        'descripcion',
        'direccion',
        'ciudad_id',
        'ubicaciongps',
        'servicio_id',
        'categoria_id',
        'likes',
        'galeria',
    ];
    protected $casts = [
        'likes' => 'integer', 
        'galeria' => AsCollection::class,
    ];
  
    public function propietarioArrendatario()
    {
        return $this->belongsTo(PropietarioArrendatario::class, 'propietarioarrendatario_id');
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'ciudad_id');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function documentos()
    {
        return $this->hasMany(documentoInmueble::class);
    }
    public function resenas()
    {
        return $this->hasMany(resenas::class, 'inmueble_id');
    }
}
