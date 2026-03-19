@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6 no-print">
        <h1 class="text-2xl font-bold text-slate-800">Sales Reports</h1>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mb-8 no-print border border-slate-100">
        <form action="{{ route('reports.sales') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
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
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-bold flex-1 transition h-[42px]">
                    Generate Report
                </button>
                <button type="button" onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg font-bold transition h-[42px] flex items-center justify-center gap-2">
                    <span>🖨️</span> Print PDF
                </button>
            </div>
        </form>
    </div>

    @if(request()->filled(['month', 'year']))
    <div class="bg-white p-10 rounded-2xl shadow-sm border border-slate-200 printable-area">
        <div class="flex justify-between border-b-2 border-slate-100 pb-8 mb-8">
            <div>
                <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Sales Performance Statement</h2>
                <p class="text-slate-500">Period: <span class="font-bold text-slate-700">{{ date('F', mktime(0,0,0,request('month'),1)) }} {{ request('year') }}</span></p>
            </div>
            <div class="text-right">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Monthly Revenue</p>
                <h3 class="text-5xl font-black text-emerald-600">RM{{ number_format($totalSales, 2) }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">Total Cash</p>
                <h4 class="text-xl font-bold text-slate-700">RM{{ number_format($totalCash, 2) }}</h4>
            </div>
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">Total Card</p>
                <h4 class="text-xl font-bold text-slate-700">RM{{ number_format($totalCard, 2) }}</h4>
            </div>
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">Total E-Wallet</p>
                <h4 class="text-xl font-bold text-slate-700">RM{{ number_format($totalEWallet, 2) }}</h4>
            </div>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="text-slate-400 text-xs uppercase tracking-widest border-b">
                    <th class="py-4 px-2">Date</th>
                    <th class="py-4 px-2">Transaction ID</th>
                    <th class="py-4 px-2 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="text-slate-600 text-sm">
    @forelse($sales as $sale)
    <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
        <td class="py-4 px-2 font-medium">{{ $sale->created_at->format('M d, Y') }}</td>
        <td class="py-4 px-2 font-mono text-xs text-slate-400">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</td>
        
        <td class="py-4 px-2 text-right font-bold text-slate-800">
            RM {{ number_format($sale->row_total, 2) }}
        </td>
    </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-12 text-center text-slate-400 italic">No sales recorded for this period.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-12 text-center no-print border-t border-slate-100 pt-8">
            <p class="text-slate-400 text-xs italic">End of monthly sales report</p>
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    .no-print, nav, aside, .flex.justify-between.items-center.mb-6.no-print { display: none !important; }
    .printable-area { 
        border: none !important; 
        width: 100% !important; 
        position: absolute !important; 
        left: 0 !important; 
        top: 0 !important; 
        padding: 0 !important;
        box-shadow: none !important;
    }
    body { background-color: white !important; }
}
</style>
@endsection