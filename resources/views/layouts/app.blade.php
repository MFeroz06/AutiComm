<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutiComm')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-[#F4F8FB] text-slate-800 min-h-screen antialiased">

@auth
    @php
        $user = auth()->user();
        $isAdmin = in_array(strtolower($user->role ?? ''), ['ngo admin', 'ngo administrator', 'admin']);
        $displayName = $user->name ?? $user->email ?? 'User';
        $initials = collect(explode(' ', trim($displayName)))
            ->filter()
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');
    @endphp

    <div class="flex min-h-screen">
        <!-- Left Sidebar (Exact SDD Soft Ice Blue) -->
        <aside class="w-64 bg-[#EAF3FA] border-r border-[#D6E6F2] flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="px-6 py-5 border-b border-[#D6E6F2]">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#2482B2] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            A
                        </span>
                        <div>
                            <div class="text-lg font-bold text-slate-900 leading-tight">AutiComm</div>
                            <div class="text-[10px] font-semibold tracking-wider text-slate-500 uppercase">
                                {{ $isAdmin ? 'NGO Admin Portal' : 'Parent / Guardian Portal' }}
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Sidebar Navigation Links -->
                <nav class="p-3 space-y-1 text-sm font-medium">
                    @if($isAdmin)
                        <a href="{{ url('/dashboard') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('dashboard') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Overview</span>
                        </a>
                        <a href="{{ url('/reports/screenings') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('reports/screenings*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Screening Reports</span>
                        </a>
                        <a href="{{ url('/screening/questions') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('screening/questions*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>M-CHAT-R Questions</span>
                        </a>
                        <a href="{{ url('/reports') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('reports') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Analytics</span>
                        </a>
                        <a href="{{ url('/alerts') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('alerts*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Emergency Alerts</span>
                            @if(!empty($unreadAlertsCount))
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadAlertsCount }}</span>
                            @endif
                        </a>
                        <a href="{{ url('/users') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('users*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Users &amp; Families</span>
                        </a>
                    @else
                        <a href="{{ url('/children') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('children*') || request()->is('dashboard') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Child Profile</span>
                        </a>
                        <a href="{{ url('/screening') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('screening*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>M-CHAT-R Screening</span>
                        </a>
                        <a href="{{ url('/aac/child') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('aac/child*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>AAC Child Mode</span>
                        </a>
                        <a href="{{ url('/aac/customize') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('aac/customize*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Customize AAC</span>
                        </a>
                        <a href="{{ url('/reports') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('reports*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Reports &amp; Progress</span>
                        </a>
                        <a href="{{ url('/notifications') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->is('notifications*') ? 'bg-[#D5E9F7] text-[#1B6B93] font-semibold' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            <span>Notifications</span>
                            @if(!empty($unreadNotificationsCount))
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadNotificationsCount }}</span>
                            @endif
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Sidebar Bottom Section -->
            <div class="p-3 border-t border-[#D6E6F2] space-y-2">
                @if(!$isAdmin)
                    <a href="{{ url('/emergency-sos') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                        <span>&#9888;</span>
                        <span>Emergency SOS</span>
                    </a>
                @endif

                <div class="flex items-center justify-between bg-white/85 border border-[#D6E6F2] rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#2482B2] text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ $initials ?: 'U' }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">{{ $displayName }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $user->role ?? 'Parent / Guardian' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" title="Logout" class="text-slate-400 hover:text-red-600 text-xs font-semibold px-1.5 py-1">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Right Side: Top Bar + Page Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- White Top Header Bar -->
            <header class="bg-white border-b border-[#E2EBF2] px-8 py-4 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">
                        @yield('header_title', 'Dashboard')
                    </h1>
                    @hasSection('header_subtitle')
                        <p class="text-xs text-slate-500 mt-0.5">@yield('header_subtitle')</p>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @yield('header_actions')
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-8 pt-4">
                @if(session('success'))
                    <div class="bg-[#E3F6EC] border border-[#B7E4CC] text-[#1D7A4D] px-4 py-3 rounded-lg text-sm mb-2">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm mb-2">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Main Content -->
            <main class="flex-1 px-8 py-6">
                @yield('content')
            </main>
        </div>
    </div>

@else
    <!-- Guest Layout (Welcome, Login, Register — Matches SDD Soft Ice Blue & Ocean Blue) -->
    <div class="min-h-screen flex flex-col">
        <nav class="bg-[#EAF3FA] border-b border-[#D6E6F2]">
            <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#2482B2] text-white flex items-center justify-center font-bold text-sm shadow-sm">A</span>
                    <span class="text-lg font-bold text-slate-900">AutiComm</span>
                </a>
                <div class="flex items-center gap-4 text-sm font-medium">
                    <a href="{{ url('/login') }}" class="text-slate-700 hover:text-[#2482B2]">Login</a>
                    <a href="{{ url('/register') }}" class="bg-[#2482B2] hover:bg-[#1C6C96] text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition">
                        Register
                    </a>
                </div>
            </div>
        </nav>

        <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-10">
            @yield('content')
        </main>

        <footer class="bg-[#EAF3FA] border-t border-[#D6E6F2] text-center text-xs text-slate-600 py-4">
            &copy; {{ date('Y') }} AutiComm — Autism Early Screening &amp; Support System
        </footer>
    </div>
@endauth

@stack('scripts')
</body>
</html>