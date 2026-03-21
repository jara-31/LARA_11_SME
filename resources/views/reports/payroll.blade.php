@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6 no-print">
        <h1 class="text-2xl font-bold text-slate-800">Payroll Reports</h1>
        <p class="text-slate-400 text-sm mt-1">Generate and print employee payroll statements</p>
    </div>

    {{-- Filter Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 no-print">
        <form action="{{ route('reports.payroll') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Employee</label>
                <select name="user_id" class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Month</label>
                <select name="month" class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ request('month', date('n')) == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest mb-2" style="color: #475569;">Year</label>
                <input type="number" name="year" value="{{ request('year', date('Y')) }}"
                    class="w-full rounded-xl px-4 py-2.5 text-sm border border-slate-200 focus:outline-none">
            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background-color: #1a1a2e; color: #10b981;"
                    onmouseover="this.style.backgroundColor='#2d2d4e';"
                    onmouseout="this.style.backgroundColor='#1a1a2e';">
                    Generate
                </button>
                <button type="button" onclick="window.print()"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background-color: #f1f5f9; color: #475569;"
                    onmouseover="this.style.backgroundColor='#e2e8f0';"
                    onmouseout="this.style.backgroundColor='#f1f5f9';">
                    🖨️ Print
                </button>
            </div>
        </form>
    </div>

    {{-- Payroll Statement --}}
    @if($selectedEmployee)
    <div class="bg-white rounded-2xl border border-slate-200 p-8 printable-area">

        {{-- Statement Header --}}
        <div class="flex justify-between items-start pb-6 mb-6 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Payroll Statement</h2>
                <p class="text-slate-400 text-sm mt-2">
                    Employee: <span class="font-bold text-slate-700">{{ $selectedEmployee->name }}</span>
                </p>
                <p class="text-slate-400 text-sm mt-1">
                    Branch:
                    <span class="font-bold" style="color: #059669;">
                        {{ $selectedEmployee->branch->name ?? 'Main Branch' }}
                    </span>
                </p>
                <p class="text-slate-400 text-sm mt-1">
                    Hourly Rate:
                    <span class="font-bold" style="color: #059669;">
                        RM{{ number_format($selectedEmployee->hourly_wage, 2) }}
                    </span>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color: #94a3b8;">Total Net Earnings</p>
                <p class="text-4xl font-bold" style="color: #059669;">RM{{ number_format($totalPayroll, 2) }}</p>
            </div>
        </div>

        {{-- Attendance Table --}}
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Date</th>
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Time In</th>
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Time Out</th>
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest text-right" style="color: #64748b;">Earned Today</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $log)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                    <td class="py-4 px-2 text-sm font-medium text-slate-600">
                        {{ \Carbon\Carbon::parse($log->date)->format('M d, Y') }}
                    </td>
                    <td class="py-4 px-2 text-sm font-bold font-mono" style="color: #059669;">
                        {{ $log->time_in ?? '--' }}
                    </td>
                    <td class="py-4 px-2 text-sm font-bold font-mono" style="color: #d97706;">
                        {{ $log->time_out ?? '--' }}
                    </td>
                    <td class="py-4 px-2 text-right font-bold text-slate-800">
                        @if($log->time_in && $log->time_out)
                            @php
                                $h = \Carbon\Carbon::parse($log->time_in)->diffInMinutes(\Carbon\Carbon::parse($log->time_out)) / 60;
                                $e = $h * $selectedEmployee->hourly_wage;
                            @endphp
                            RM{{ number_format($e, 2) }}
                        @else
                            <span style="color: #cbd5e1;">RM0.00</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-sm italic" style="color: #94a3b8;">
                        No attendance records for this period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Statement Footer --}}
        <div class="mt-10 pt-6 border-t border-slate-100 flex justify-between items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color: #94a3b8;">Generated On</p>
                <p class="text-xs text-slate-500">{{ now()->format('d M Y, h:i A') }}</p>
            </div>
            <div class="text-center">
                <p class="text-xs italic" style="color: #94a3b8;">End of report for {{ $selectedEmployee->name }}</p>
            </div>
            <div class="text-center">
                <div class="w-32 border-b border-slate-300 mb-1"></div>
                <p class="text-xs font-bold uppercase tracking-widest" style="color: #94a3b8;">Signature</p>
            </div>
        </div>

    </div>
    @endif

</div>

<style>
@media print {
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .no-print, nav, aside, header { display: none !important; }
    .printable-area {
        border: none !important;
        width: 100% !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        padding: 20px !important;
        margin: 0 !important;
        box-shadow: none !important;
    }
    body { background-color: white !important; }
}
</style>

@endsection