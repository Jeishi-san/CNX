<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TicketComponent extends Pivot
{
    protected $table = 'ticket_components';

    protected $fillable = [
        'ticket_id',
        'component_id',
        'quantity',
        'remarks',
    ];
}
