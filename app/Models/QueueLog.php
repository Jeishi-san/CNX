<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QueueLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'queued_at',
        'started_at',
        'ended_at',
        'queue_position',
        'remarks'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
