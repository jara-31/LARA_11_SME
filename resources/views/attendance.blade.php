@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Attendance</h1>
        <p class="text-slate-400 text-sm mt-1">Clock in and out for your shift</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="mb-5 px-5 py-4 rounded-xl text-sm font-semibold flex items-center gap-3"
        style="background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46;">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-5 px-5 py-4 rounded-xl text-sm font-semibold flex items-center gap-3"
        style="background-color: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b;">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v4m0 4h.01M12 3a9 9 0 100 18A9 9 0 0012 3z"/>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Main Clock Card --}}
    <div class="rounded-2xl p-12 text-center"
        style="background: linear-gradient(160deg, #d1fae5 0%, #a7f3d0 60%, #6ee7b7 100%);">

        <p class="text-xs font-bold uppercase tracking-widest mb-4"
            style="color: #065f46; letter-spacing: 0.2em;">
            Current Time
        </p>

        <div id="realtime-clock"
            class="font-mono font-bold leading-none mb-3"
            style="font-size: 96px; color: #1a1a2e; letter-spacing: 0.05em;">
            {{ now()->format('H:i:s') }}
        </div>

        <p class="font-bold uppercase tracking-widest mb-10"
            style="color: #065f46; font-size: 13px; letter-spacing: 0.15em;">
            {{ strtoupper(now()->format('l, F j, Y')) }}
        </p>

        {{-- Subtle divider --}}
        <div class="mx-auto mb-10" style="width: 48px; height: 2px; background: rgba(6,79,58,0.3);"></div>

        {{-- Glass Buttons --}}
        <div class="grid grid-cols-2 gap-4 max-w-lg mx-auto">
            <form action="{{ route('attendance.clock-in') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-4 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background: rgba(255,255,255,0.55); border: 1.5px solid rgba(255,255,255,0.9); color: #065f46;"
                    onmouseover="this.style.background='rgba(255,255,255,0.75)';"
                    onmouseout="this.style.background='rgba(255,255,255,0.55)';">
                    Clock In
                </button>
            </form>
            <form action="{{ route('attendance.clock-out') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-4 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background: rgba(255,255,255,0.55); border: 1.5px solid rgba(255,255,255,0.9); color: #4c1d95;"
                    onmouseover="this.style.background='rgba(255,255,255,0.75)';"
                    onmouseout="this.style.background='rgba(255,255,255,0.55)';">
                    Clock Out
                </button>
            </form>
        </div>

    </div>

</div>

<script>
    setInterval(() => {
        const now = new Date();
        document.getElementById('realtime-clock').innerText =
            now.toLocaleTimeString('en-GB', { hour12: false });
    }, 1000);
</script>

@endsection