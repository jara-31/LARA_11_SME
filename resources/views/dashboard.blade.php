@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">System Overview</h1>
        <p class="text-slate-400 text-sm mt-1">Welcome back, {{ auth()->user()->name }}! Here is your attendance and earnings history.</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        
        {{-- Total Monthly Pay --}}
        <div class="rounded-2xl border p-6" style="background-color: #d1fae5; border-color: #6ee7b7;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #065f46;">Total Monthly Pay</p>
                    <h3 class="text-3xl font-bold" style="color: #064e3b;">
                        RM {{ number_format($totalMonthlyEarnings, 2) }}
                    </h3>
                    <p class="text-xs mt-2 italic" style="color: #059669;">
                        Based on RM {{ number_format(auth()->user()->hourly_wage, 2) }}/hour
                    </p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background-color: #a7f3d0;">
                    💰
                </div>
            </div>
        </div>

        {{-- Hourly Wage --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #64748b;">Your Hourly Wage</p>
                    <h3 class="text-3xl font-bold text-slate-800">
                        RM {{ number_format(auth()->user()->hourly_wage, 2) }}
                    </h3>
                    <p class="text-xs mt-2 italic" style="color: #94a3b8;">Fixed Rate</p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background-color: #f1f5f9;">
                    ⏱️
                </div>
            </div>
        </div>

    </div>

    {{-- Attendance Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <p class="font-bold text-slate-800">Attendance History</p>
            <p class="text-xs text-slate-400 mt-0.5">Your clock-in and clock-out records with earnings</p>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr style="background-color: #f8fafc;">
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Date</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Clock In</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Clock Out</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Notes</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-widest text-right" style="color: #64748b;">Earned Today</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-slate-600">
                        {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold font-mono" style="color: #059669;">
                        {{ $attendance->time_in ?? '--:--' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold font-mono" style="color: #d97706;">
                        {{ $attendance->time_out ?? 'Active' }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($attendance->note)
                            <span class="px-2 py-1 rounded-lg text-xs font-bold uppercase tracking-tight"
                                style="background-color: #fef3c7; color: #78350f; border: 1px solid #fcd34d;">
                                {{ $attendance->note }}
                            </span>
                        @else
                            <span class="text-xs italic" style="color: #cbd5e1;">Normal Shift</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-right font-bold text-slate-800">
                        @if($attendance->time_in && $attendance->time_out && auth()->user()->hourly_wage > 0)
                            @php
                                $in  = \Carbon\Carbon::parse($attendance->time_in);
                                $out = \Carbon\Carbon::parse($attendance->time_out);
                                $totalHours = $in->diffInMinutes($out) / 60;
                                $earned = $totalHours * auth()->user()->hourly_wage;
                            @endphp
                            RM {{ number_format($earned, 2) }}
                        @else
                            <span class="text-xs italic" style="color: #94a3b8;">
                                {{ auth()->user()->hourly_wage > 0 ? 'Active' : 'Set Wage' }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-sm italic" style="color: #94a3b8;">
                        No attendance records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection