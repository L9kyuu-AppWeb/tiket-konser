<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'phone', 'email', 'category'])]
class Ticket extends Model
{
    const CATEGORIES = [
        'VIP' => 500000,
        'Festival' => 350000,
        'Reguler Tengah' => 200000,
        'Reguler Kanan' => 150000,
        'Reguler Kiri' => 150000,
    ];

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            $ticket->price = self::CATEGORIES[$ticket->category] ?? 0;
        });

        static::created(function (Ticket $ticket) {
            $ticket->ticket_id = 'TKT-' . str_pad((string) $ticket->id, 5, '0', STR_PAD_LEFT);
            $ticket->save();
        });
    }
}
