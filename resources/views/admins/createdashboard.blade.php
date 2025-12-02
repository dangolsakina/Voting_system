<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 p-8">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-6xl font-bold">Admin Dashboard</h1>
        <div class="flex gap-2">
            <a href="{{ route('candidates.create') }}" 
               class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                Add Candidate
            </a>
            <a href="{{ route('candidates.index') }}" 
               class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                View Candidates
            </a>
            <a href="{{ route('admin.pending') }}" 
               class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                Approve Voter
            </a>
            <a href="{{ route('rounds.index') }}" 
               class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                Round Update/view
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold">Total Candidates</h2>
            <p class="text-3xl font-bold">{{ $totalCandidates }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold">Total Voters</h2>
            <p class="text-3xl font-bold">{{ $totalVoters }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold">Total Votes</h2>
            <p class="text-3xl font-bold">{{ $totalVotes }}</p>
        </div>
    </div>

    <!-- Candidates Table -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">Current Candidates & Votes</h2>

        @if($candidates->isEmpty())
            <p class="text-red-500">No candidates available.</p>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-purple-200 text-center">
                        <th class="border p-2">Photo</th>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Party</th>
                        <th class="border p-2">Position</th>
                        <th class="border p-2">Age</th>
                        <th class="border p-2">Gender</th>
                        <th class="border p-2">Candidate ID</th>
                        <th class="border p-2">Total Votes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidates as $candidate)
                        <tr class="text-center">
                            <td class="border p-2">
                                @if($candidate->photo)
                                    <img src="{{ asset('storage/'.$candidate->photo) }}" class="w-16 h-16 object-cover rounded mx-auto">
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
                            <td class="border p-2 font-bold">{{ $candidate->votes_count ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</body>
</html>
