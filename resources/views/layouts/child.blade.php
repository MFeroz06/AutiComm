<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutiComm — Child Mode')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-blue-50 text-gray-900 min-h-screen flex flex-col select-none">

    <!-- Minimal Top Bar (Exit to Parent Mode) -->
    <header class="bg-white shadow-sm px-6 py-3 flex justify-between items-center">
        <span class="text-lg font-bold text-blue-700">AutiComm AAC</span>
        <a href="{{ url('/dashboard') }}" class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-semibold">
            Exit Child Mode
        </a>
    </header>

    <!-- Full-Width High-Contrast Board Area -->
    <main class="flex-grow p-4 sm:p-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>