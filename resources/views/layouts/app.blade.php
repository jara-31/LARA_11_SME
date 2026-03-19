<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RYNA POS</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @media print {
            .no-print { display: none !important; }
            
            /* Ensures the main content starts from the left edge */
            .flex, .flex-1 { display: block !important; }
            body { background: white !important; }
            main { padding: 0 !important; margin: 0 !important; }
        }
    </style>
</head>

<body class="font-sans antialiased text-slate-900 bg-slate-50">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="no-print w-64 bg-slate-900 text-white flex flex-col min-h-screen shadow-2xl z-20 transition-all duration-300">
            <div class="p-6 border-b border-slate-800">
                <h2 class="text-white text-xl font-black tracking-tight uppercase italic">RYNA <span class="text-emerald-500">POS</span></h2>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <span class="mr-3 text-lg">📊</span> Overview
                </a>

                @if(Auth::user()->role !== 'admin')
                    <a href="{{ route('attendance.index') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('attendance.index') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="mr-3 text-lg">⏰</span> Attendance
                    </a>
                @endif

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('users.index') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="mr-3 text-lg">👥</span> User Management
                    </a>

                    <a href="{{ route('attendance.logs') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('attendance.logs') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="mr-3 text-lg">📝</span> Attendance Logs
                    </a>
                @endif

                <a href="{{ route('sales.index') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('sales.index') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <span class="mr-3 text-lg">💰</span> Sales Records
                </a>

                @if(Auth::user()->role === 'admin')
                    <div class="px-4 py-4 mt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-t border-slate-800">
                        Analytics & Reports
                    </div>

                    <a href="{{ route('reports.payroll') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('reports.payroll') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="mr-3 text-lg">📄</span> Payroll
                    </a>
                    <a href="{{ route('reports.sales') }}" class="flex items-center p-3 text-sm font-semibold rounded-lg {{ request()->routeIs('reports.sales') ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="mr-3 text-lg">📈</span> Sales Report
                    </a>
                @endif
            </nav>

            <div class="p-6 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center py-2.5 px-4 text-xs font-bold text-red-400 bg-red-950/30 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                        🚪 Log Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50">
    
            <header class="no-print bg-slate-900 border-b border-slate-800 h-16 flex items-center justify-between px-12 shrink-0 shadow-lg">
                <div class="flex items-center">
                    <div class="flex items-center px-4 py-1.5 bg-slate-800/50 border border-emerald-500/30 rounded-full">
                        <span class="relative flex h-2 w-2 mr-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        
                        <span class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.2em]">
                            {{ session('active_branch', 'SYSTEM ACTIVE') }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center">
                    <div class="flex flex-col items-end pr-4"> 
                        <p class="text-sm font-bold text-white leading-none mb-1 whitespace-nowrap">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest leading-none">
                            {{ Auth::user()->role }}
                        </p>
                    </div>
                    
                    <div class="w-10 h-10 bg-emerald-500 text-slate-900 rounded-lg flex items-center justify-center font-black shadow-lg">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8"> 
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
</body>
</html>