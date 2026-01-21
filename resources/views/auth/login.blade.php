<!-- resources/views/auth/login.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">

        <h1 class="text-2xl font-bold text-center mb-6">Login</h1>

        <!-- Show registration success -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.perform') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="mt-1 w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300"
                >
                @error('email')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input
                    type="password"
                    name="password"
                    class="mt-1 w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300"
                >
                @error('password')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input
                    type="checkbox"
                    name="remember"
                    class="mr-2 rounded border-gray-300"
                >
                <span class="text-sm text-gray-700">Remember Me</span>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition"
            >
                Login
            </button>

            <!-- Already logged in -->
            @if(auth()->check())
                <p class="text-sm text-center text-gray-600">
                    You are already logged in.
                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
                        Go to Dashboard
                    </a>
                </p>
            @endif
        </form>

        <!-- Register link -->
        <p class="mt-4 text-sm text-center text-gray-600">
            Don't have an account?
            <a href="{{ route('register.show') }}" class="text-blue-600 hover:underline">
                Register
            </a>
        </p>

    </div>

</body>
</html>
