<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Candidate</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 flex justify-center items-center min-h-screen">

    <a href="{{ route('candidates.index') }}" 
       class="absolute top-6 left-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
        ← Back
    </a>

    <div class="bg-white p-8 rounded-lg shadow-lg w-1/2">
        <h1 class="text-3xl font-bold mb-6 text-center">Edit Candidate</h1>

        <form action="{{ route('candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="text" name="Name" value="{{ $candidate->Name }}" placeholder="Name" class="w-full border p-2 rounded mb-3">
            <input type="number" name="CandidateId" value="{{ $candidate->CandidateId }}" placeholder="Candidate ID" class="w-full border p-2 rounded mb-3">
            <input type="text" name="PartyName" value="{{ $candidate->PartyName }}" placeholder="Party Name" class="w-full border p-2 rounded mb-3">
            <input type="text" name="Position" value="{{ $candidate->Position }}" placeholder="Position" class="w-full border p-2 rounded mb-3">
            <input type="number" name="Age" value="{{ $candidate->Age }}" placeholder="Age" class="w-full border p-2 rounded mb-3">

            <select name="Gender" class="w-full border p-2 rounded mb-3">
                <option value="">Select Gender</option>
                <option value="Male" {{ $candidate->Gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $candidate->Gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>

            <select name="round_id" class="w-full border p-2 rounded mb-3" required>
                <option value="">Select Round</option>
                @foreach($rounds as $round)
                    <option value="{{ $round->id }}" {{ $candidate->round_id == $round->id ? 'selected' : '' }}>
                        {{ $round->name }} ({{ $round->status }})
                    </option>
                @endforeach
            </select>

            <input type="file" name="photo" class="w-full border p-2 rounded mb-3">
            <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded hover:bg-purple-700 transition">
                Update Candidate
            </button>
        </form>
    </div>

</body>
</html>
