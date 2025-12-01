<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Voters</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-purple-300 to-indigo-600 p-8">

    
    <a href="{{ route('admins.dashboard') }}" 
       class="absolute top-6 right-6 bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-900 transition">
        ← Back
    </a>

    <h1 class="text-3xl font-bold text-black mb-6">Pending Voters</h1>

    
    <table class="min-w-full bg-white rounded shadow-lg">
        <thead>
            <tr class="bg-purple-600 text-white">
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">National ID</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($voters as $voter)
            <tr class="border-b">
                <td class="px-6 py-3">{{ $voter->name }}</td>
                <td class="px-6 py-3">{{ $voter->email }}</td>
                <td class="px-6 py-3">{{ $voter->national_id }}</td>

                <td class="px-6 py-3">
                    <a href="{{ route('admin.approve', $voter->id) }}" 
                       class="text-green-600 font-semibold hover:underline">
                        Approve
                    </a> 
                    |
                    <a href="{{ route('admin.reject', $voter->id) }}" 
                       class="text-red-600 font-semibold hover:underline">
                        Reject
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
