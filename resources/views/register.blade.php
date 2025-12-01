<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Registration</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 min-h-screen flex justify-center items-center">

<div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center text-purple-500">Voter Registration</h1>

    @if ($errors->any())
        <div class="text-red-600 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('voter.register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" placeholder="Enter your name" required>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded" placeholder="Enter your email" required>
        </div>
        <div>
            <label class="block text-gray-700 mb-1">National Id</label>
            <input type="text" name="national_id" placeholder="National ID" class="w-full border p-2 mb-3 rounded">
        </div>
        <div>
            <label class="block text-gray-700 mb-1">Phone Number</label>
            <input type="text" name="phone" placeholder="Phone Number" class="w-full border p-2 mb-3 rounded">
        </div>
        <div>
            <label class="block text-gray-700 mb-1">Address</label>
            <textarea name="address" placeholder="Address" class="w-full border p-2 mb-3 rounded"></textarea>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded" placeholder="Create a password" required>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border p-2 rounded" placeholder="Confirm password" required>
        </div>

        <button type="submit" class="w-full bg-purple-500 text-gray-800 py-2 rounded hover:bg-purple-700 transition">
            Register
        </button>

        <p class="text-center text-sm mt-4 text-gray-600">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-purple-600 hover:underline">Login</a>
        </p>
    </form>
</div>

</body>
</html>
