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
       
         $rounds = VotingRound::with('candidates')
        ->orderByRaw("FIELD(status, 'active') ASC") // active last
        ->orderBy('created_at', 'desc')           // past rounds on top
        ->get();

    return view('candidates.index', compact('rounds'));
    }

  
public function create()
{
    $rounds = VotingRound::where('status', 'active')
                ->orderBy('created_at', 'desc')  
                ->get();

    return view('candidates.create', compact('rounds'));
}

public function store(Request $request)
{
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
    }
    else{
         $photoPath = null;
    }

    Candidate::create([
        'Name' => $request->input('Name'),
        'CandidateId' => $request->input('CandidateId'),
        'PartyName' => $request->input('PartyName'),
        'Position' => $request->input('Position'),
        'Age' => $request->input('Age'),
        'Gender' => $request->input('Gender'),
        
        'Photo' => $photoPath,
        'round_id' =>$request->input('round_id'),
    ]);

    return redirect()->route('candidates.create')->with('success', 'Candidate added successfully!');
}
public function manageCandidates()
{
    $rounds = VotingRound::with('candidates')
        ->orderByRaw("FIELD(status, 'active') ASC") 
        ->orderBy('created_at', 'desc')           
        ->get();

    return view('admins.manage', compact('rounds'));
}
 public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        $rounds = VotingRound::all(); 

        return view('candidates.edit', compact('candidate', 'rounds'));
    }

    public function update(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);

        $request->validate([
            'Name' => 'required|string|max:255',
            'CandidateId' => 'required|integer',
            'PartyName' => 'required|string|max:255',
            'Position' => 'required|string|max:255',
            'Age' => 'required|integer',
            'Gender' => 'required|string',
            'round_id' => 'required|exists:voting_rounds,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        $candidate->Name = $request->Name;
        $candidate->CandidateId = $request->CandidateId;
        $candidate->PartyName = $request->PartyName;
        $candidate->Position = $request->Position;
        $candidate->Age = $request->Age;
        $candidate->Gender = $request->Gender;
        $candidate->round_id = $request->round_id;

        if ($request->hasFile('photo')) {
            if ($candidate->photo) {
                Storage::delete('public/'.$candidate->photo);
            }
            $candidate->photo = $request->file('photo')->store('photos', 'public');
        }

        $candidate->save();

        return redirect()->route('candidates.manage')
                         ->with('success', 'Candidate updated successfully!');
    }
     public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);

        // Delete photo if exists
        if ($candidate->photo) {
            Storage::delete('public/' . $candidate->photo);
        }

        $candidate->delete();

        return redirect()->route('candidates.manage')
                         ->with('success', 'Candidate deleted successfully!');
    }

}
