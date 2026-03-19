@extends('layouts.app')

@section('content')
<div style="padding-top:120px; padding-bottom:100px; text-align: center; background-color: #f8fafc; min-height: 100vh;">

    @if(session('success'))
        <div style="width: 90%; margin: 0 auto 20px auto; padding: 20px; background-color: #ecfdf5; border: 2px solid #25be8b; border-radius: 15px; color: #065f46; font-weight: bold; display: flex; align-items: center; justify-content: center; gap: 10px;">
            <span style="font-size: 20px;">✅</span> 
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="width: 90%; margin: 0 auto 20px auto; padding: 20px; background-color: #fef2f2; border: 2px solid #ef4444; border-radius: 15px; color: #991b1b; font-weight: bold; display: flex; align-items: center; justify-content: center; gap: 10px;">
            <span style="font-size: 20px;">⚠️</span> 
            {{ session('error') }}
        </div>
    @endif

    <div style="background: #ffffff; border-radius: 20px; padding: 60px; border: 1px solid #e2e8f0; margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-weight: 700; letter-spacing: 3px; font-size: 13px;">CURRENT TIME</p>
        <div id="realtime-clock" style="font-size: 110px; font-weight: 900; color: #1e1b4b; line-height: 1; margin-top:15px; font-family: 'Courier New', Courier, monospace;">
            {{ now()->format('H:i:s') }}
        </div>
        <p style="font-size: 18px; color: #64748b; font-weight: 600; margin-top: 25px;">
            {{ strtoupper(now()->format('l, F j, Y')) }}
        </p>
    </div>

    <div style="display: flex; justify-content: center;gap:20px; width:90%; margin:0 auto;">
    <form action="{{ route('attendance.clock-in') }}" method="POST" style="flex:1;">
        @csrf 
        <button type="submit" style="width: 100%; padding: 15px; background:#25be8b; border: none; color: #ffffff; border-radius: 12px; font-size: 16px; font-weight: 900; cursor: pointer; box-shadow: 0 4px 14px 0 rgba(37, 190, 139, 0.39);">
            ⏰ CLOCK IN
        </button>
    </form>

    <form action="{{ route('attendance.clock-out') }}" method="POST" style="flex:1;">
        @csrf
        <button type="submit" style="width: 100%; padding: 15px; background: #4f46e5; border: none; color: #ffffff; border-radius: 12px; font-size: 16px; font-weight: 900; cursor: pointer; box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.39);">
            🌙 CLOCK OUT
        </button>
    </form>

</div>

<script>
    setInterval(() => {
        const now = new Date();
        document.getElementById('realtime-clock').innerText = now.toLocaleTimeString('en-GB', { hour12: false });
    }, 1000);
</script>
@endsection