<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Production extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function teamLeaders()
    {
        return $this->hasMany(TeamLeader::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
