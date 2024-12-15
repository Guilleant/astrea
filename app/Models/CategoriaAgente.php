<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoriaAgente extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'id',
        'categoria_id',
        'agente_id',
    ];
    public function agentes(): BelongsTo
    {
        return $this->BelongsTo(Agente::class, 'agente_id');
    }
    public function categorias(): BelongsTo
    {
        return $this->BelongsTo(Categoria::class, 'categoria_id');
    }
}
