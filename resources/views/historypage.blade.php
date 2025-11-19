<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vote History</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 min-h-screen    ">

    <nav class="bg-purple-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Vote History</h1>
        <div class="space-x-4">
            <a href="{{ route('voter.dashboard') }}" class="hover:underline">Home</a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        </div>
    </nav>
    <div class="container mx-auto mt-8 bg-gradient-to-r from-purple-300 to-indigo-600  p-6 rounded-lg shadow-md">

    <h2 class="text-2xl font-semibold mb-4">Your Voting History by Round</h2>

    @if($rounds->count() == 0)
        <p class="text-red-600 text-lg">No rounds or votes available yet.</p>
    @else
        @foreach ($rounds as $round)
            <div class="mb-6">
                <h3 class="text-xl font-bold mb-2">
                    {{ $round->name }} ({{ $round->status }})
                </h3>

                @if($round->votes->count() == 0)
                    <p class="text-gray-600">You haven't voted in this round.</p>
                @else
                    <table class="w-full table-auto border-collapse mb-4">
                        <thead>
                            <tr class="bg-purple-400">
                                <th class="p-3 border">Candidate Photo</th>
                                <th class="p-3 border">Candidate Name</th>
                                <th class="p-3 border">Party</th>
                                <th class="p-3 border">Position</th>
                                <th class="p-3 border">Voted On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($round->votes as $vote)
                                <tr class="text-center">
                                    <td class="p-3 border">
                                        @if($vote->candidate && $vote->candidate->photo)
                                            <img src="{{ asset('storage/' . $vote->candidate->photo) }}" class="h-20 w-20 object-cover rounded-full mx-auto">
                                        @else
                                            <img src="{{ asset('images/default-user.png') }}" class="h-20 w-20 object-cover rounded-full mx-auto">
                                        @endif
                                    </td>
                                    <td class="p-3 border">{{ $vote->candidate->Name ?? 'Unknown' }}</td>
                                    <td class="p-3 border">{{ $vote->candidate->PartyName ?? 'N/A' }}</td>
                                    <td class="p-3 border">{{ $vote->position }}</td>
                                    <td class="p-3 border">{{ $vote->created_at->format('d M, Y h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <hr class="my-4">
            </div>
        @endforeach
    @endif

</div>

    
</body>
</html>
