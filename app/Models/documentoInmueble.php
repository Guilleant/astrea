<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\AsCollection;


class documentoInmueble extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = "id";
    protected $table = "documentosinmueble";

    protected $fillable = [
        'inmueble_id',
        'rutadocumentos'
    ];
   protected $casts = [
        'rutadocumentos'> AsCollection::class,
    ];
   
    public function inmueble()
    {
        return $this->belongsTo(Inmueble::class);
    }
}
