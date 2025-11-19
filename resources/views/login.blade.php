<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 min-h-screen flex justify-center items-center">

<div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center text-purple-500">Voter Login</h1>

    @if(session('error'))
        <p class="text-red-600 text-center mb-4">{{ session('error') }}</p>
    @endif
     @if ($errors->any())
        <div class="text-red-600 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('voter.login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded" placeholder="Enter your email" required>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="w-full bg-purple-500 text-white py-2 rounded hover:bg-purple-700 transition">
            Login
        </button>

        <p class="text-center text-sm mt-4 text-gray-600">
            Don’t have an account? 
            <a href="{{ route('register') }}" class="text-purple-600 hover:underline">Register</a>
        </p>
    </form>
</div>

</body>
</html>
