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
   // 'votes',
    'Photo',
];
public function votes()
{
    return $this->hasMany(Vote::class);
}


}
