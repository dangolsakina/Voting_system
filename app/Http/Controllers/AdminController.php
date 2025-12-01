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
        
    $candidates = Candidate::withCount('votes')->orderBy('votes_count','desc')->get();

    return view('admins.createdashboard', compact(
        'totalCandidates', 'totalVoters', 'totalVotes', 'candidates'
    ));

    }
    public function pending()
    {
        $voters = User::where('role', 'voter')->where('status', 'pending')->get();
        return view('admins.pending', compact('voters'));
    }

    public function approve($id)
    {
        User::where('id', $id)->update(['status' => 'approved']);
        return back()->with('success', 'Voter approved.');
    }

    public function reject($id)
    {
        User::where('id', $id)->update(['status' => 'rejected']);
        return back()->with('success', 'Voter rejected.');
    }
}
