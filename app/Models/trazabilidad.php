<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class trazabilidad extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'id',
        'ticket_id',
        'agente_id',
        'comentario',
    ];

    public function tikects(): BelongsTo
    {
        return $this->BelongsTo(Ticket::class, 'ticket_id');
    }

    public function agente(): BelongsTo
    {
        return $this->BelongsTo(Agente::class, 'agente_id');
    }
}
