<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-300 to-indigo-600 text-white min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="flex justify-between items-center px-10 py-4 bg-purple-800 bg-opacity-70 shadow-md">
        <h1 class="text-2xl font-bold">Online Voting System</h1>
        <div class="space-x-6">
            <a href="{{ route('login') }}" class="hover:underline">About Us</a>
            <a href="{{ route('register') }}" class="hover:underline">Profile</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="flex flex-col justify-center items-center flex-grow text-center px-4">
        <h2 class="text-6xl font-extrabold mb-4">Welcome to the Online Voting Portal</h2>
        <p class="text-lg mb-12 max-w-2xl">
            Participate in fair and secure online elections. Register to vote, log in to your account, and make your vote count.
        </p>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="bg-white text-purple-500 font-semibold px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                Login
            </a>
            <a href="{{ route('register') }}" class="bg-purple-500 text-gray-800 font-semibold px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                Register
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 bg-purple-800 bg-opacity-80">
        <p class="text-sm">&copy; {{ date('Y') }} Online Voting System. All rights reserved.</p>
    </footer>

</body>
</html>
