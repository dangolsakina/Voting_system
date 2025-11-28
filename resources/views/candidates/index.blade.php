<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voting System - Manage Candidates</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 min-h-screen p-6">

  <!-- Back Button -->
  <a href="{{ route('admins.dashboard') }}" 
     class="absolute top-6 left-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
      ← Back
  </a>

  <div class="container mx-auto mt-8">

    <h1 class="text-4xl font-bold text-center mb-8">Manage Candidates</h1>

    @if(session('success'))
      <div class="mb-4 text-green-600 text-center">{{ session('success') }}</div>
    @endif

    @foreach($rounds as $round)
      <div class="mb-8 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">
          Round: {{ $round->name }} ({{ $round->status }})
        </h2>

        @if($round->candidates->isEmpty())
          <p class="text-red-500">No candidates for this round.</p>
        @else
          <table class="w-full border-collapse border border-gray-300">
            <thead>
              <tr class="bg-purple-200">
                <th class="border p-2">Photo</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">Party</th>
                <th class="border p-2">Position</th>
                <th class="border p-2">Age</th>
                <th class="border p-2">Gender</th>
                <th class="border p-2">Candidate ID</th>
                <th class="border p-2">Actions</th>
              </tr>
            </thead>

            <tbody>
              @foreach($round->candidates as $candidate)
                <tr class="bg-white">
                  <td class="border p-2">
                    @if($candidate->photo)
                      <img src="{{ asset('storage/'.$candidate->photo) }}" 
                           alt="{{ $candidate->Name }}" class="w-16 h-16 object-cover rounded">
                    @else
                      N/A
                    @endif
                  </td>
                  <td class="border p-2">{{ $candidate->Name }}</td>
                  <td class="border p-2">{{ $candidate->PartyName }}</td>
                  <td class="border p-2">{{ $candidate->Position }}</td>
                  <td class="border p-2">{{ $candidate->Age }}</td>
                  <td class="border p-2">{{ $candidate->Gender }}</td>
                  <td class="border p-2">{{ $candidate->CandidateId }}</td>

                  <!-- Edit & Delete -->
                  <td class="border p-2 flex justify-center space-x-2">
                    <a href="{{ route('candidates.edit', $candidate->id) }}" 
                       class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-800 transition">
                        Edit
                    </a>

                    <form action="{{ route('candidates.destroy', $candidate->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this candidate?');">
                      @csrf
                      @method('DELETE')
                      <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-800 transition">
                        Delete
                      </button>
                    </form>
                  </td>

                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    @endforeach

  </div>

</body>
</html>
