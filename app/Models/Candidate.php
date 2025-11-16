<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
   protected $fillable = [
    'Name',
    'PartyName',
    'Position',
    'Age',
    'Gender',
    'CandidateId',
    'round_id',
    'Photo',
];
public function votes()
{
    return $this->hasMany(Vote::class);
}
public function round()
    {
        return $this->belongsTo(VotingRound::class, 'round_id');
    }


}
