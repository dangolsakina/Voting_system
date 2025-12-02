<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Voting Round</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 flex justify-center items-center min-h-screen">
<a href="{{ route('rounds.index') }}" 
       class="absolute top-6 right-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
        ← Back
    </a>
<div class="bg-white p-8 rounded-lg shadow-lg w-1/2">
    <h1 class="text-3xl font-bold mb-6 text-center">Create Voting Round</h1>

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

    <form action="{{ route('round.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="text" name="name" placeholder="Round Name" class="w-full border p-2 rounded">
        <select name="status" class="w-full border p-2 rounded">
            <option value="">Select Status</option>
            <option value="active">Active</option>
            <option value="closed">Closed</option>
        </select>
        <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded">Create Round</button>
    </form>
</div>

</body>
</html>
