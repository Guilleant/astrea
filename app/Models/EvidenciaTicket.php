<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvidenciaTicket extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        //Attributes name
        'ticket_id',
        'ruta',
        'extension'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
