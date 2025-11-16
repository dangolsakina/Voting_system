<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VotingRound;
class VotingRoundController extends Controller
{
    // Show all rounds
    public function index()
    {
        $rounds = VotingRound::all();
        return view('rounds.index', compact('rounds'));
    }

     public function showCreateForm()
    {
        return view('rounds.create'); // Blade view
    }
    /*public function createRound(Request $request)
    {
        VotingRound::create([
            'name' => $request->name,
            'status' => 'active'
        ]);

        return back()->with('success', 'New voting round created');
    }

    // Close round
    public function closeRound($id)
    {
        $round = VotingRound::find($id);
        $round->status = 'closed';
        $round->save();

        return back()->with('success', 'Round closed');
    }*/
        public function createRound(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|in:active,closed',
        ]);

        VotingRound::create([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->route('round.create')->with('success', 'Round created successfully!');
    }

    // Optional: Close a round
    public function closeRound($id)
    {
        $round = VotingRound::findOrFail($id);
        $round->status = 'closed';
        $round->save();

        return redirect()->back()->with('success', 'Round closed successfully!');
    }
}
