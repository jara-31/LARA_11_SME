@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">System Overview</h1>
        <p class="text-slate-500">Welcome back, {{ auth()->user()->name }}! Here is your attendance and earnings history.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-emerald-600 rounded-2xl p-6 shadow-lg border border-emerald-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-wider">Total Monthly Pay</p>
                    <h3 class="text-white text-3xl font-extrabold mt-1">
                        RM {{ number_format($totalMonthlyEarnings, 2) }}
                    </h3>
                </div>
                <div class="bg-emerald-500 p-3 rounded-xl text-white text-2xl">💰</div>
            </div>
            <p class="text-emerald-100 text-xs mt-4 italic">Calculated based on RM {{ number_format(auth()->user()->hourly_wage, 2) }}/hour</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Your Hourly Wage</p>
                    <h3 class="text-slate-800 text-3xl font-extrabold mt-1">RM {{ number_format(auth()->user()->hourly_wage, 2) }}</h3>
                </div>
                <div class="bg-slate-100 p-3 rounded-xl text-slate-500 text-2xl">⏱️</div>
            </div>
            <p class="text-slate-400 text-xs mt-4 italic text-right">Fixed Rate</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Date</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Clock In</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Clock Out</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700">Notes</th> 
                    <th class="px-6 py-4 text-sm font-semibold text-slate-700 text-right">Earned Today</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $attendance)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                        {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}
                    </td>
                    
                    <td class="px-6 py-4 text-sm text-emerald-600 font-bold">
                        {{ $attendance->time_in ?? '--:--' }}
                    </td>
                    
                    <td class="px-6 py-4 text-sm text-orange-600 font-bold">
                        {{ $attendance->time_out ?? 'Active' }}
                    </td>

                   <td class="px-6 py-4 text-sm">
    @if($attendance->note)
        <span class="inline-block px-2 py-1 text-[10px] font-bold uppercase tracking-tight bg-amber-100 text-amber-700 rounded-md border border-amber-200 leading-none">
            {{ $attendance->note }}
        </span>
    @else
        <span class="text-slate-300 text-xs italic">Normal Shift</span>
    @endif
</td>

                    <td class="px-6 py-4 text-sm text-right font-bold text-slate-800">
                        @if($attendance->time_in && $attendance->time_out && auth()->user()->hourly_wage > 0)
                            @php
                                $in = \Carbon\Carbon::parse($attendance->time_in);
                                $out = \Carbon\Carbon::parse($attendance->time_out);
                                $totalHours = $in->diffInMinutes($out) / 60;
                                $earned = $totalHours * auth()->user()->hourly_wage;
                            @endphp
                            RM {{ number_format($earned, 2) }}
                        @else
                            <span class="text-slate-400 text-xs font-normal italic">
                                {{ auth()->user()->hourly_wage > 0 ? 'Active' : 'Set Wage' }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                    <tr><td colspan="5" class="text-center p-12 text-slate-500">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection