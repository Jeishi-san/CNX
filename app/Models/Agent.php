<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'team_leader_id'];


    public function teamLeader()
    {
        return $this->belongsTo(TeamLeader::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}


