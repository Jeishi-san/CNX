<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Component extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'is_available'];

    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'ticket_components')
                    ->withPivot('quantity', 'remarks');
    }
}


