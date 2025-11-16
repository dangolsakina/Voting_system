<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Vote extends Model
{
  use HasFactory;

    protected $fillable = [
        'user_id',
        'candidate_id',
        'position',
        'round_id',
    ];

    // Relationship: each vote belongs to a user (voter)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: each vote belongs to a candidate
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    public function round()
    {
        return $this->belongsTo(VotingRound::class);
    }
}
