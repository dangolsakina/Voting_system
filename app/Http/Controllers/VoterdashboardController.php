<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\VotingRound;
class VoterdashboardController extends Controller
{
    public function showdashboard()
    {
       
    $activeRound = VotingRound::where('status', 'active')->first();

    if (!$activeRound) {
        return view('voterdashboard', [
            'candidates' => [],
            'activeRoundName' => 'No Active Round'
        ]);
    }

    $candidates = Candidate::where('round_id', $activeRound->id)
        ->get()
        ->groupBy('Position');

    return view('voterdashboard', [
        'candidates' => $candidates,
        'activeRoundName' => $activeRound->name
    ]);
    }
    public function voteHistory(){
        
       
        $userId = auth()->id();  

    $rounds = VotingRound::with(['votes' => function ($query) use ($userId) {
        $query->where('user_id', $userId);   
    }, 'votes.candidate'])
    ->get();

    return view('historypage', compact('rounds'));
        }
  
public function store(Request $request, $candidateId)
{
    $user = Auth::user();
    $candidate = Candidate::findOrFail($candidateId);
    $position = $candidate->Position;

    $alreadyVoted = Vote::where('user_id', $user->id)
        ->where('position', $position)
        ->exists();

    if ($alreadyVoted) {
        return back()->with('error', 'You have already voted for the position of ' . $position);
    }
    $activeRound = VotingRound::where('status', 'active')->first();
    Vote::create([
        'user_id' => $user->id,
        'candidate_id' => $candidateId,
        'round_id' => $activeRound->id,
        'position' => $position,
    ]);

    return back()->with('success', 'Vote successfully recorded for ' . $position);
}




 public function showCandidates()
    {
        $activeRound = VotingRound::where('status', 'active')->first();

        $candidates = Candidate::where('round_id', $activeRound->id)->get();

        return view('vote', compact('candidates', 'activeRound'));
    }


}
