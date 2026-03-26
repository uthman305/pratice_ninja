<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ninja App</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-gray-900 text-white p-4 shadow-lg">
        <div class="max-w-5xl mx-auto flex justify-between">
            <h1 class="text-xl font-bold">🥷 Ninja Manager</h1>
            <div class="space-x-4">
                <a href="/ninjas" class="hover:text-gray-300">All Ninjas</a>
                <a href="/ninjas/create" class="bg-indigo-500 px-3 py-1 rounded hover:bg-indigo-600">
                    Add Ninja
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto mt-8">
        @yield('content')
    </div>

</body>
</html>
