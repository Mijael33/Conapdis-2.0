<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctioningTicketArticle extends Model
{
    protected $table = 'sanctioning_ticket_articles';

    protected $fillable = [
        'sanctioning_ticket_id',
        'nombre_articulo',
        'monto',
    ];

    // Relación con SanctioningTicket
    public function sanctioningTicket()
    {
        return $this->belongsTo(SanctioningTicket::class);
    }
}
