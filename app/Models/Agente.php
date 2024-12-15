<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agente extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'id',
        'user_id',
        'telefono',
    ];

  public function ticket()
    {
        return $this->hasMany(Ticket::class, 'agente_id', 'local');
    }

  public function categoriagente(): HasMany
    {
        return $this->hasMany(CategoriaAgente::class, 'agente_id');


} 

  public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');


} 

public function trazabilidad(): HasMany
{
    return $this->hasMany(trazabilidad::class, 'agente_id');


} 

public function viatico(): HasMany
{
    return $this->hasMany(viatico::class, 'agente_id');


} 
}