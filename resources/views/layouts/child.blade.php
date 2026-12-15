<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutiComm — Child Mode')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-[#F4F8FB] text-slate-900 min-h-screen flex flex-col select-none antialiased">

    <!-- Minimal Top Bar (No Edit/Delete Controls — Safe for Child Mode) -->
    <header class="bg-white border-b border-[#D6E6F2] px-4 sm:px-6 py-3 flex flex-wrap justify-between items-center gap-3 shadow-sm">
        <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-[#2482B2] text-white flex items-center justify-center font-bold text-base shadow-sm">
                A
            </span>
            <div>
                <div class="text-lg font-bold text-slate-900 leading-tight">AutiComm AAC</div>
                <div class="text-[11px] font-semibold text-[#2482B2] uppercase tracking-wider">Child Communication Mode</div>
            </div>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            @yield('header_controls')
            <a href="{{ url('/dashboard') }}"
               class="text-sm bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 px-4 py-2 rounded-xl font-semibold transition">
                Exit Child Mode
            </a>
        </div>
    </header>

    <!-- Full-Width High-Contrast Board Area -->
    <main class="flex-grow p-4 sm:p-6 max-w-7xl w-full mx-auto">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>