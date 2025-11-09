<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voting System</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">
  <div class="bg-white p-8 rounded-lg shadow-lg w-1/2 text-center">
    <h1 class="text-3xl font-bold mb-6">Voting System</h1>

    @if(session('success'))
      <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
      <thead>
        <tr class="bg-gray-200">
          <th class="border p-2">Photo</th>
          <th class="border p-2">Name</th>
          <th class="border p-2">PartyName</th>
          <th class="border p-2">Position</th>
          <th class="border p-2">Age</th>
          <th class="border p-2">Gender</th>
          <th class="border p-2">Votes</th>
          <th class="border p-2">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($candidates as $candidate)
          <tr>
            <td class="border p-2">
            @if($candidate->photo)
               <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->Name }}" class="w-16 h-16 object-cover rounded">
            @else
                N/A
            @endif
           </td>
            <td class="border p-2">{{ $candidate->Name }}</td>
            <td class="border p-2">{{ $candidate->PartyName }}</td>
            <td class="border p-2">{{ $candidate->Position }}</td>
            <td class="border p-2">{{ $candidate->Age }}</td>
            <td class="border p-2">{{ $candidate->Gender }}</td>
            <td class="border p-2">{{ $candidate->Votes }}</td>
            <td class="border p-2">
              <a href="{{ route('vote', $candidate->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Vote</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>
