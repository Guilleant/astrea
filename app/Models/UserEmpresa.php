<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEmpresa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'empresa_id',
        'telefono',
        'user_id',  // Asegúrate de que user_id esté aquí
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function ticket()
    {
        return $this->hasMany(Ticket::class, 'user_empresa_id', 'local');
    }
}
