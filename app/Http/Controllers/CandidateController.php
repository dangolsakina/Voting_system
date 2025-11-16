<?php

/*namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CandidateController extends Controller
{
    //
}*/


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\VotingRound;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::all();
        return view('candidates.index', compact('candidates'));
    }

    /*public function vote($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->increment('votes');
        return redirect()->back()->with('success', 'Vote added!');
    }*/
    // Show the add candidate form
public function create()
{
    $rounds = VotingRound::all(); // fetch all rounds
    return view('candidates.create', compact('rounds'));
    //return view('candidates.create'); // Blade view for admin
}

// Store candidate in database
public function store(Request $request)
{
    // Validate form inputs
    $request->validate([
        'Name' => 'required|string|max:255',
        'CandidateId' => 'required|integer|min:500|unique:candidates,CandidateId',
        'PartyName' => 'required|string|max:255',
        'Position' => 'required|string|max:100',
        'Age' => 'required|integer|min:18',
        'Gender' => 'required|string|max:10',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
   

    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('photos', 'public'); 
        // stores image in storage/app/public/photos
    }
    else{
         $photoPath = null;
    }

    // Create new candidate record
    Candidate::create([
        'Name' => $request->input('Name'),
        'CandidateId' => $request->input('CandidateId'),
        'PartyName' => $request->input('PartyName'),
        'Position' => $request->input('Position'),
        'Age' => $request->input('Age'),
        'Gender' => $request->input('Gender'),
        //'votes' => 0, // initial votes
        'Photo' => $photoPath,
        'round_id' =>$request->input('round_id'),
    ]);

    return redirect()->route('candidates.create')->with('success', 'Candidate added successfully!');
}

}
