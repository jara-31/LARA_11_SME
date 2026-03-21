<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RYNA SME</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .flex, .flex-1 { display: block !important; }
            body { background: white !important; }
            main { padding: 0 !important; margin: 0 !important; }
        }
    </style>
</head>

<body class="font-sans antialiased" style="background-color: #f1f5f9;">
<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="no-print w-64 flex flex-col min-h-screen z-20" style="background-color: #1a1a2e;">

        {{-- Logo --}}
        <div class="px-5 py-5 border-b" style="border-color: rgba(255,255,255,0.05);">
            <div class="flex items-center gap-3">
                <svg width="36" height="36" viewBox="0 0 48 48">
                    <polygon points="24,3 43,13.5 43,34.5 24,45 5,34.5 5,13.5" fill="#10b981"/>
                    <polygon points="24,10 36,17 36,31 24,38 12,31 12,17" fill="#1a1a2e"/>
                    <polygon points="24,16 31,20 31,28 24,32 17,28 17,20" fill="#10b981" opacity="0.4"/>
                    <text x="24" y="29" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="600" font-family="sans-serif">R</text>
                </svg>
                <div>
                    <p class="font-bold italic" style="color: #ffffff; margin: 0; font-size: 15px;">
                        <span style="color: #10b981;">RYNA</span> SME
                    </p>
                    <p class="uppercase tracking-widest" style="color: #475569; margin: 2px 0 0; font-size: 9px; letter-spacing: 0.12em;">Back-office</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto">

            {{-- Main section label --}}
            <p class="uppercase tracking-widest font-bold px-3 mb-2"
                style="color: #475569; font-size: 9px; letter-spacing: 0.15em;">Main</p>

            {{-- Overview --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('dashboard') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">📊</span> Overview
            </a>

            {{-- Attendance (employee only) --}}
            @if(Auth::user()->role !== 'admin')
            <a href="{{ route('attendance.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('attendance.index') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">⏰</span> Attendance
            </a>
            @endif

            {{-- User Management (admin only) --}}
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('users.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('users.index') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">👥</span> User Management
            </a>

            {{-- Attendance Logs (admin only) --}}
            <a href="{{ route('attendance.logs') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('attendance.logs') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">📝</span> Attendance Logs
            </a>
            @endif

            {{-- Sales Records --}}
            <a href="{{ route('sales.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('sales.index') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">💰</span> Sales Records
            </a>

            {{-- Reports section (admin only) --}}
            @if(Auth::user()->role === 'admin')
            <p class="uppercase tracking-widest font-bold px-3 mb-2 mt-5"
                style="color: #475569; font-size: 9px; letter-spacing: 0.15em;">Analytics & Reports</p>

            <a href="{{ route('reports.payroll') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('reports.payroll') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">📄</span> Payroll
            </a>

            <a href="{{ route('reports.sales') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-semibold transition-all"
                style="font-size: 14px; {{ request()->routeIs('reports.sales') ? 'background: linear-gradient(90deg, rgba(16,185,129,0.2), transparent); border-left: 2px solid #10b981; color: #10b981;' : 'color: #cbd5e1; border-left: 2px solid transparent;' }}">
                <span style="font-size: 15px;">📈</span> Sales Report
            </a>
            @endif

        </nav>

        {{-- Logout --}}
        <div class="px-3 py-4 border-t" style="border-color: rgba(255,255,255,0.05);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition-all"
                    style="font-size: 14px; background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.12); color: #f87171;"
                    onmouseover="this.style.background='rgba(239,68,68,0.18)';"
                    onmouseout="this.style.background='rgba(239,68,68,0.08)';">
                    🚪 Log Out
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        {{-- TOPBAR --}}
        <header class="no-print h-14 flex items-center justify-between px-8 shrink-0 border-b"
            style="background-color: #1a1a2e; border-color: rgba(255,255,255,0.04);">

            {{-- Branch indicator --}}
            <div class="flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
                        style="background-color: #10b981;"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2"
                        style="background-color: #10b981;"></span>
                </span>
                <span class="font-bold uppercase tracking-widest"
                    style="color: #10b981; font-size: 11px; letter-spacing: 0.15em;">
                    {{ session('active_branch', 'SYSTEM ACTIVE') }}
                </span>
            </div>

            {{-- User info --}}
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="font-bold leading-none mb-1"
                        style="color: #e2e8f0; font-size: 13px;">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="font-bold uppercase tracking-widest leading-none"
                        style="color: #818cf8; font-size: 10px; letter-spacing: 0.1em;">
                        {{ Auth::user()->role }}
                    </p>
                </div>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold"
                    style="background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; font-size: 14px;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>

    </div>
</div>
</body>
</html>