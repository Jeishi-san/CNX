<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
    'ticket_number',
    'agent_id',
    'team_leader_id',
    'production_id',
    'component',
    'issue_description',
    'status',
];


    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function teamLeader()
    {
        return $this->belongsTo(TeamLeader::class);
    }

    public function production()
    {
        return $this->belongsTo(Production::class);
    }

    public function itPersonnel()
    {
        return $this->belongsTo(ItPersonnel::class);
    }

    public function components()
    {
        return $this->belongsToMany(Component::class, 'ticket_components')
                    ->withPivot('quantity', 'remarks');
    }
}
