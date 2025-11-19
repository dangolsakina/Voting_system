<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Candidate;
use \App\Models\User;
use \App\Models\Vote;
class AdminController extends Controller
{
   public function admindashboard()
    {
        $totalCandidates = Candidate::count();
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotes = Vote::count();
        // Join candidates + votes
   /* $votes = Candidate::leftJoin('votes', 'candidates.id', '=', 'votes.candidate_id')
        ->select(
            'candidates.*',
            \DB::raw('COUNT(votes.id) as votes_count')
        )
        ->groupBy(
            'candidates.id',
            'candidates.CandidateId',
            'candidates.Name',
            'candidates.PartyName',
            'candidates.Position',
            'candidates.Age',
            'candidates.Gender',
            'candidates.Photo'
        )
        ->get();*/

       return view('admins.createdashboard', compact('totalCandidates', 'totalVoters', 'totalVotes',));
       
       
        // return view('admins.createdashboard');
       
    }
}
