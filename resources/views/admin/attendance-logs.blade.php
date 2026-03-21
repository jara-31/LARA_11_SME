@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Attendance Logs</h1>
        <p class="text-slate-400 text-sm mt-1">Monitor staff clock-in and clock-out activity</p>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="font-bold text-slate-800">Staff Attendance</p>
                <p class="text-xs text-slate-400 mt-0.5">All clock-in and clock-out records</p>
            </div>
            {{-- Live indicator --}}
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full border" style="background-color: #d1fae5; border-color: #6ee7b7;">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background-color: #10b981;"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2" style="background-color: #10b981;"></span>
                </span>
                <span class="text-xs font-bold uppercase tracking-wider" style="color: #065f46;">Live</span>
            </div>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr style="background-color: #f8fafc;">
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Employee</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Date</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest text-center" style="color: #64748b;">Clock In</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest text-center" style="color: #64748b;">Clock Out</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest text-center" style="color: #64748b;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-800">{{ $log->user->name }}</p>
                        <p class="text-xs mt-0.5" style="color: #94a3b8;">{{ $log->user->username }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ \Carbon\Carbon::parse($log->date)->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-center font-mono text-sm font-bold" style="color: #059669;">
                        {{ $log->time_in }}
                    </td>
                    <td class="px-6 py-4 text-center font-mono text-sm font-bold" style="color: #dc2626;">
                        {{ $log->time_out ?? '--:--:--' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($log->time_out)
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                style="background-color: #f1f5f9; color: #475569;">
                                Shift ended
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold animate-pulse"
                                style="background-color: #d1fae5; color: #065f46;">
                                On duty
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm italic" style="color: #94a3b8;">
                        No attendance records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection