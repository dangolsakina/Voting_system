<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class candidate extends Model
{
   protected $fillable = [
    'Name',
    'PartyName',
    'Position',
    'Age',
    'Gender',
    'votes',
    'Photo',
];

}
