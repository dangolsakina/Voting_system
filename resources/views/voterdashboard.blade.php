<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voter Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600  p-8">

    <nav class="bg-purple-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-6xl font-bold">Voter Dashboard</h1>
        <div class="space-x-4">
            <a href="{{ route('voter.dashboard') }}" class="hover:underline">Home</a>
            <a href="{{ route('voter.history') }}" class="hover:underline">Vote History</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>
    <div class="container mx-auto mt-8 p-6 bg-purple rounded-lg shadow-md">

    <h2 class="text-3xl font-semibold mb-6 text-center">Available Candidates</h2>

    @foreach($candidates as $position => $candidateGroup)

        <h3 class="text-2xl font-bold mb-4">{{ $position }}</h3>

        <div class="flex space-x-6 overflow-x-auto pb-4">
            @foreach($candidateGroup as $candidate)
                
                <div class="min-w-[250px] border rounded-lg p-4 shadow hover:shadow-lg transition bg-white">

                    <div class="flex flex-col items-center">
                        
                        @if($candidate->photo)
                            <img src="{{ asset('storage/' . $candidate->photo) }}" 
                                 class="w-32 h-32 rounded-full object-cover mb-3">
                        @else
                            <img src="{{ asset('images/default-user.png') }}" 
                                 class="w-32 h-32 rounded-full object-cover mb-3">
                        @endif

                        <h3 class="text-xl font-bold">{{ $candidate->Name }}</h3>
                        <p class="text-gray-600">Party: {{ $candidate->PartyName }}</p>
                        <p class="text-gray-600">Age: {{ $candidate->Age }}</p>
                        <p class="text-gray-600">Gender: {{ $candidate->Gender }}</p>

                        @php
                            $alreadyVoted = \App\Models\Vote::where('user_id', Auth::id())
                                ->where('position', $candidate->Position)
                                ->exists();
                        @endphp

                        @if($alreadyVoted)
                            <button disabled 
                                class="bg-purple-400 text-white px-4 py-2 mt-3 rounded cursor-not-allowed">
                                Already Voted
                            </button>
                        @else
                            <form method="POST" action="{{ route('vote.cast', $candidate->id) }}">
                                @csrf
                                <button type="submit"
                                    class="bg-purple-600 text-white px-4 py-2 mt-3 rounded hover:bg-purple-700 transition">
                                    Vote
                                </button>
                            </form>
                        @endif

                    </div>

                </div>

            @endforeach
        </div>

        <hr class="my-6">

    @endforeach
</div>

    

</body>
</html>
