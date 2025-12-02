<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voting Rounds</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 flex justify-center items-center min-h-screen">
<a href="{{ route('admins.dashboard') }}" 
       class="absolute top-6 right-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
        ← Back
    </a>
<div class="container mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-6 text-center mx-auto w-fit">Voting Rounds</h1>


    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <a href="{{ route('round.create') }}" class="bg-purple-400 text-purple px-4 py-2 rounded mb-4 inline-block">Add Round</a>

    <table class="w-full table-auto border-collapse mt-10">
        <thead>
            <tr class="bg-purple-400">
                <th class="p-3 border">ID</th>
                <th class="p-3 border">Name</th>
                <th class="p-3 border">Status</th>
                <th class="p-3 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rounds as $round)
                <tr class="text-center">
                    <td class="p-3 border">{{ $round->id }}</td>
                    <td class="p-3 border">{{ $round->name }}</td>
                    <td class="p-3 border">{{ ucfirst($round->status) }}</td>
                    <td class="p-3 border">
                        @if($round->status === 'active')
                            <form action="{{ route('round.close', $round->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded">Close</button>
                            </form>
                        @else
                            <span class="text-gray-600">Closed</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
