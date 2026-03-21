@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6 no-print">
        <h1 class="text-2xl font-bold text-slate-800">Sales Reports</h1>
        <p class="text-slate-400 text-sm mt-1">Generate and print monthly sales statements</p>
    </div>

    {{-- Filter Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6 no-print">
        <form action="{{ route('reports.sales') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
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
            <div class="md:col-span-2 flex gap-3">
                <button type="submit"
                    class="flex-1 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background-color: #1a1a2e; color: #10b981;"
                    onmouseover="this.style.backgroundColor='#2d2d4e';"
                    onmouseout="this.style.backgroundColor='#1a1a2e';">
                    Generate Report
                </button>
                <button type="button" onclick="window.print()"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background-color: #f1f5f9; color: #475569;"
                    onmouseover="this.style.backgroundColor='#e2e8f0';"
                    onmouseout="this.style.backgroundColor='#f1f5f9';">
                    🖨️ Print PDF
                </button>
            </div>
        </form>
    </div>

    {{-- Report Output --}}
    @if(request()->filled(['month', 'year']))
    <div class="bg-white rounded-2xl border border-slate-200 p-8 printable-area">

        {{-- Report Header --}}
        <div class="flex justify-between items-start pb-6 mb-6 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Sales Performance Statement</h2>
                <p class="text-slate-400 text-sm mt-1">Period:
                    <span class="font-bold text-slate-600">
                        {{ date('F', mktime(0,0,0,request('month'),1)) }} {{ request('year') }}
                    </span>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color: #94a3b8;">Total Monthly Revenue</p>
                <p class="text-4xl font-bold" style="color: #059669;">RM{{ number_format($totalSales, 2) }}</p>
            </div>
        </div>

        {{-- Cash / Card / E-Wallet Summary --}}
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="rounded-2xl border p-5" style="background-color: #d1fae5; border-color: #6ee7b7;">
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #065f46;">Total Cash</p>
                <p class="text-xl font-bold" style="color: #064e3b;">RM{{ number_format($totalCash, 2) }}</p>
            </div>
            <div class="rounded-2xl border p-5" style="background-color: #ede9fe; border-color: #c4b5fd;">
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #4c1d95;">Total Card</p>
                <p class="text-xl font-bold" style="color: #3b0764;">RM{{ number_format($totalCard, 2) }}</p>
            </div>
            <div class="rounded-2xl border p-5" style="background-color: #fef3c7; border-color: #fcd34d;">
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #78350f;">Total E-Wallet</p>
                <p class="text-xl font-bold" style="color: #451a03;">RM{{ number_format($totalEWallet, 2) }}</p>
            </div>
        </div>

        {{-- Transactions Table --}}
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Date</th>
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest" style="color: #64748b;">Transaction ID</th>
                    <th class="py-3 px-2 text-xs font-bold uppercase tracking-widest text-right" style="color: #64748b;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                    <td class="py-4 px-2 text-sm font-medium text-slate-600">
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y') }}
                    </td>
                    <td class="py-4 px-2 font-mono text-xs" style="color: #94a3b8;">
                        #{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="py-4 px-2 text-right font-bold text-slate-800">
                        RM {{ number_format($sale->total_sales, 2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-12 text-center text-sm italic" style="color: #94a3b8;">
                        No sales recorded for this period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Footer --}}
        <div class="mt-10 pt-6 border-t border-slate-100 text-center no-print">
            <p class="text-xs italic" style="color: #94a3b8;">End of monthly sales report</p>
        </div>

    </div>
    @endif

</div>

<style>
@media print {
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .no-print, nav, aside { display: none !important; }
    .printable-area {
        border: none !important;
        width: 100% !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        padding: 20px !important;
        box-shadow: none !important;
    }
    body { background-color: white !important; }
}
</style>

@endsection