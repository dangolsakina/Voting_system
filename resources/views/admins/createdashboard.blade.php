<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600  p-8">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-6xl font-bold">Admin Dashboard</h1>
        <div class="flex gap-2"></div>
         <a href="{{ route('candidates.create') }}" 
           class="bg-blue hover:bg-purple-300 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
            Add Candidate
         </a>
         <a href="{{ route('candidates.index') }}" 
               class="bg-blue hover:bg-purple-300 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                View Candidates
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-blue hover:bg-purple-300 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">Logout</button>
            </form>
            
        </div>
    </div>
    

    <div class="grid grid-cols-3 gap-6">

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
    

   

    

</body>
</html>
