<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'id',
        'consecutivo',
        'user_empresa_id',
        'categoria_id',
        'descripcion',
        'agente_id',
        'estado',
        'fechaCierre',
    ];

    public function userempresa(): BelongsTo
    {
        return $this->belongsTo(UserEmpresa::class, 'user_empresa_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(categoria::class, 'categoria_id');
    }

    public function agente(): BelongsTo
    {
        return $this->belongsTo(agente::class, 'agente_id');
    }
    public function trazanilidad(): HasMany
    {
        return $this->hasMany(trazabilidad::class, 'ticket_id');
    }

    public function viatico(): HasMany
    {
        return $this->hasMany(viatico::class, 'ticket_id');
    }

    public function evidencias()
    {
        return $this->hasMany(EvidenciaTicket::class, 'ticket_id');
    }
}
