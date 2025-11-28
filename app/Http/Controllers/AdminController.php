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
        // Fetch all candidates with vote count
    $candidates = Candidate::withCount('votes')->get();

    return view('admins.createdashboard', compact(
        'totalCandidates', 'totalVoters', 'totalVotes', 'candidates'
    ));

       //return view('admins.createdashboard', compact('totalCandidates', 'totalVoters', 'totalVotes',));
       
       
        
       
    }
}
