
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Assyifa Vehicle Rental</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css') 
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-2xl rounded-2xl w-full max-w-md p-8">
        <h2 class="text-3xl font-bold text-center text-green-700 mb-6">Login</h2>

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-600">Email</label>
                <input type="email" name="email" id="email" required autofocus
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-600">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500">
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="rounded text-green-600">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:underline">
                    Forgot Password?
                </a>
            </div>

            <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition duration-300">
                Sign In
            </button>

            <p class="text-center text-sm text-gray-600 mt-4">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-green-600 hover:underline">Register</a>
            </p>
        </form>
    </div>
</body>
</html>
