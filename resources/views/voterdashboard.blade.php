<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voter Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Voter Dashboard</h1>
        <div class="space-x-4">
            <a href="{{ route('voter.dashboard') }}" class="hover:underline">Home</a>
            <a href="{{ route('voter.history') }}" class="hover:underline">Vote History</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-8 p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-3xl font-semibold text-center mb-6">Available Candidates</h2>

        @if(session('success'))
            <div class="mb-4 text-green-600 text-center font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 text-red-600 text-center font-medium">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($candidates as $candidate)
                <div class="border rounded-lg p-4 shadow hover:shadow-lg transition">
                    <div class="flex flex-col items-center">
                        @if($candidate->photo)
                            <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Candidate Photo" class="w-32 h-32 object-cover rounded-full mb-3">
                        @else
                            <img src="{{ asset('images/default-user.png') }}" alt="No Photo" class="w-32 h-32 object-cover rounded-full mb-3">
                        @endif

                        <h3 class="text-xl font-bold mb-1">{{ $candidate->Name }}</h3>
                        <p class="text-gray-600 mb-1">Party: {{ $candidate->PartyName }}</p>
                        <p class="text-gray-600 mb-1">Position: {{ $candidate->Position }}</p>
                        <p class="text-gray-600 mb-1">Age: {{ $candidate->Age }}</p>
                        <p class="text-gray-600 mb-3">Gender: {{ $candidate->Gender }}</p>
                        <p class="text-gray-600 mb-1">CandidateId: {{ $candidate->CandidateId }}</p>

                        @php
                            $alreadyVoted = \App\Models\Vote::where('user_id', Auth::id())
                                ->where('position', $candidate->Position)
                                ->exists();
                        @endphp

                        @if($alreadyVoted)
                            <button disabled class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed">
                                Already Voted
                            </button>
                        @else
                            <form method="POST" action="{{ route('vote.cast', $candidate->id) }}">
                                @csrf
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                                    Vote
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
