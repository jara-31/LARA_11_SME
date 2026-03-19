@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6 no-print">
        <h1 class="text-2xl font-bold text-slate-800">Payroll Reports</h1>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mb-8 no-print border border-slate-100">
        <form action="{{ route('reports.payroll') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Employee</label>
                <select name="user_id" class="w-full border-slate-200 rounded-lg text-sm">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Month</label>
                <select name="month" class="w-full border-slate-200 rounded-lg text-sm">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ request('month', date('n')) == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Year</label>
                <input type="number" name="year" value="{{ request('year', date('Y')) }}" class="w-full border-slate-200 rounded-lg text-sm">
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-bold flex-1 transition h-[42px]">
                    Generate
                </button>
                <button type="button" onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg font-bold transition h-[42px] flex items-center justify-center gap-2">
                    <span>🖨️</span> Print PDF
                </button>
            </div>
        </form>
    </div>

    @if($selectedEmployee)
<div class="bg-white p-10 rounded-2xl shadow-sm border border-slate-200 printable-area">
    <div class="flex justify-between border-b-2 border-slate-100 pb-8 mb-8">
        <div>
            <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Payroll Statement</h2>
            <p class="text-slate-500">Employee: <span class="font-bold text-slate-700">{{ $selectedEmployee->name }}</span></p>
            
            <p class="text-slate-500">Branch: <span class="font-bold text-emerald-600">{{ $selectedEmployee->branch->name ?? 'Main Branch' }}</span></p>
            
            <p class="text-slate-500">Hourly Rate: <span class="font-bold text-emerald-600">RM{{ number_format($selectedEmployee->hourly_wage, 2) }}</span></p>
        </div>
        <div class="text-right">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Net Earnings</p>
            <h3 class="text-5xl font-black text-emerald-600">RM{{ number_format($totalPayroll, 2) }}</h3>
        </div>
    </div>

    <table class="w-full text-left">
        <thead>
            <tr class="text-slate-400 text-xs uppercase tracking-widest border-b">
                <th class="py-4 px-2">Date</th>
                <th class="py-4 px-2">Time In</th> 
                <th class="py-4 px-2">Time Out</th> 
                <th class="py-4 px-2 text-right">Earned Today</th>
            </tr>
        </thead>
        <tbody class="text-slate-600 text-sm">
            @foreach($attendances as $log)
            <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                <td class="py-4 px-2 font-medium">{{ \Carbon\Carbon::parse($log->date)->format('M d, Y') }}</td>
                <td class="py-4 px-2 text-emerald-600 font-semibold">{{ $log->time_in ?? '--' }}</td>
                <td class="py-4 px-2 text-orange-600 font-semibold">{{ $log->time_out ?? '--' }}</td>
                <td class="py-4 px-2 text-right font-bold text-slate-800">
                    @if($log->time_in && $log->time_out)
                        @php
                            $h = \Carbon\Carbon::parse($log->time_in)->diffInMinutes(\Carbon\Carbon::parse($log->time_out)) / 60;
                            $e = $h * $selectedEmployee->hourly_wage;
                        @endphp
                        RM{{ number_format($e, 2) }}
                    @else
                        <span class="text-slate-300">RM0.00</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="mt-12 flex justify-between items-end border-t border-slate-100 pt-8">
        <div class="text-left">
            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Generated On</p>
            <p class="text-slate-600 text-xs">{{ now()->format('d M Y, h:i A') }}</p>
        </div>
        <div class="text-center">
            <p class="text-slate-400 text-xs italic">End of report for {{ $selectedEmployee->name }}</p>
        </div>
        <div class="w-32 border-b border-slate-300 pb-1 text-center">
            <p class="text-[10px] uppercase text-slate-400 font-bold">Signature</p>
        </div>
    </div>
</div>
@endif
</div>

<style>
/* Clean printing logic */
@media print {
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    /* Hide navigation, sidebars, and the filter form */
    .no-print, nav, aside, header, .flex.justify-between.items-center.mb-6.no-print { 
        display: none !important; 
    }
    /* Make the report fill the whole page */
    .printable-area { 
        border: none !important; 
        width: 100% !important; 
        position: absolute !important; 
        left: 0 !important; 
        top: 0 !important; 
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    body { background-color: white !important; }
}
</style>
@endsection