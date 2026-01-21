<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-lg bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Edit Task
        </h1>

        <!-- Success message -->
        @if(session('success'))
            <p class="mb-4 text-green-600 text-center font-medium">
                {{ session('success') }}
            </p>
        @endif

        <!-- Edit form -->
        <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Title
                </label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                @error('title')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description
                </label>
                <textarea
                    name="description"
                    rows="4"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition duration-200"
            >
                Update Task
            </button>
        </form>

        <div class="mt-6 text-center">
            <a
                href="{{ route('dashboard') }}"
                class="text-blue-600 hover:underline text-sm"
            >
                ← Back to Dashboard
            </a>
        </div>
    </div>

</body>
</html>
