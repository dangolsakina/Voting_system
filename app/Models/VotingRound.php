<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VotingRound extends Model
{
    protected $fillable = ['name', 'status'];

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'round_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'round_id');
    }
}
