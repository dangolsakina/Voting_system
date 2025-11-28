<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Candidate</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 flex justify-center items-center min-h-screen ">
<!-- Back Button -->
    <a href="{{ route('admins.dashboard') }}" 
       class="absolute top-6 left-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
        ← Back
    </a>
<div class="bg-purple p-8 rounded-lg shadow-lg w-1/2">
    <h1 class="text-3xl font-bold mb-6 text-center">Add Candidate</h1>

    @if(session('success'))
        <div class="mb-4 text-green-600 text-center">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('candidates.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
        @csrf
        <input type="text" name="Name" placeholder="Name" class="w-full border p-2 rounded">
        <input type="number" name="CandidateId" placeholder="Candidate Id" class="w-full border p-2 rounded">
        <input type="text" name="PartyName" placeholder="Party Name" class="w-full border p-2 rounded">
        <input type="text" name="Position" placeholder="Position" class="w-full border p-2 rounded">
        <input type="number" name="Age" placeholder="Age" class="w-full border p-2 rounded">
        <select name="Gender" class="w-full border p-2 rounded">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <!-- Added Round Selection -->
        <select name="round_id" class="w-full border p-2 rounded" required>
            <option value="">Select Round</option>
            @foreach($rounds as $round)
                <option value="{{ $round->id }}">{{ $round->name }} ({{ $round->status }})</option>
            @endforeach
        </select>

        <input type="file" name="photo" placeholder="photo" class="w-full border p-2 rounded">
        <button type="submit" class="w-full bg-purple-400 text-white py-2 rounded">Add Candidate</button>
    </form>
</div>

</body>
</html>
