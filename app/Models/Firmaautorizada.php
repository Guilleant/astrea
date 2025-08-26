<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Firmaautorizada extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'user_id',
        'nombreFirma',
        'cargoFirma',
        'rutaFirma',
    ];

    public function certsuelofirmas()
    {
        return $this->hasMany(Certsuelofirma::class, 'firmaAutorizada_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }
}
