<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Models\Vote;
class VoterdashboardController extends Controller
{
    public function showdashboard()
    {
        $candidates = Candidate::all(); // fetch all candidates from DB
        return view('voterdashboard', compact('candidates'));
    }
   /* public function vote(Request $request, $candidateId)
{
    $user = Auth::user();

    $candidate = Candidate::findOrFail($candidateId);
    $position = $candidate->Position; // assuming 'Position' column exists in candidates

    // Check if user already voted for this position
    $alreadyVoted = Vote::where('user_id', $user->id)
                        ->where('position', $position)
                        ->exists();

    if ($alreadyVoted) {
        return back()->with('error', 'You have already voted for the position of ' . $position);
    }

    // Record the vote
    Vote::create([
        'user_id' => $user->id,
        'candidate_id' => $candidateId,
        'position' => $position,
    ]);

    return back()->with('success', 'Vote recorded for ' . $position);
}
    public function index()
{
    $candidates = Candidate::all();
    return view('voter', compact('candidates'));
}*/
public function store(Request $request, $candidateId)
{
    $user = Auth::user();
    $candidate = Candidate::findOrFail($candidateId);
    $position = $candidate->Position;

    // Check if already voted for this position
    $alreadyVoted = Vote::where('user_id', $user->id)
        ->where('position', $position)
        ->exists();

    if ($alreadyVoted) {
        return back()->with('error', 'You have already voted for the position of ' . $position);
    }

    Vote::create([
        'user_id' => $user->id,
        'candidate_id' => $candidateId,
        'position' => $position,
    ]);

    return back()->with('success', 'Vote successfully recorded for ' . $position);
}



}
