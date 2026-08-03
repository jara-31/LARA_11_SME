@extends('layouts.app')

@section('content')
<div class="p-8">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Sales Records</h1>
        <p class="text-slate-400 text-sm mt-1">Submit your end of day sales figures</p>
    </div>

    @if($alreadySubmittedToday)

        {{-- Already Submitted State --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-6"
                style="background-color: #d1fae5;">
                <svg class="w-10 h-10" fill="none" stroke="#059669" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Sales Recorded!</h2>
            <p class="text-slate-400 text-sm mb-8">
                Your end-of-day sales for today have already been successfully submitted.
            </p>
            <span class="px-6 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest"
                style="background-color: #f1f5f9; color: #94a3b8;">
                Locked for today
            </span>
        </div>

    @else

        {{-- Error --}}
        @if(session('error'))
        <div class="mb-5 px-5 py-4 rounded-xl text-sm font-semibold"
            style="background-color: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b;">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST" id="sales-form">
            @csrf

            {{-- 3 Payment Method Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                {{-- Cash Card --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="p-5 flex items-center gap-3" style="background-color: #d1fae5;">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                            style="background-color: #a7f3d0;">💵</div>
                        <div>
                            <p class="font-bold text-sm" style="color: #065f46;">Cash Payment</p>
                            <p class="text-xs" style="color: #059669;">Physical cash collected</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest mb-3"
                            style="color: #64748b;">Enter Amount (RM)</p>
                        <input type="number" step="0.01" name="cash" id="cash"
                            min="0" required placeholder="0.00"
                            class="w-full rounded-xl px-4 py-3 font-bold text-center focus:outline-none focus:ring-2 transition"
                            style="background-color: #f8fafc; border: 1px solid #e2e8f0; color: #0f172a; font-size: 24px;">
                    </div>
                </div>

                {{-- Card Payment --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="p-5 flex items-center gap-3" style="background-color: #ede9fe;">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                            style="background-color: #ddd6fe;">💳</div>
                        <div>
                            <p class="font-bold text-sm" style="color: #4c1d95;">Card Payment</p>
                            <p class="text-xs" style="color: #6d28d9;">Debit / credit card</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest mb-3"
                            style="color: #64748b;">Enter Amount (RM)</p>
                        <input type="number" step="0.01" name="card" id="card"
                            min="0" required placeholder="0.00"
                            class="w-full rounded-xl px-4 py-3 font-bold text-center focus:outline-none focus:ring-2 transition"
                            style="background-color: #f8fafc; border: 1px solid #e2e8f0; color: #0f172a; font-size: 24px;">
                    </div>
                </div>

                {{-- E-Wallet --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="p-5 flex items-center gap-3" style="background-color: #fef3c7;">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                            style="background-color: #fde68a;">📱</div>
                        <div>
                            <p class="font-bold text-sm" style="color: #78350f;">E-Wallet</p>
                            <p class="text-xs" style="color: #92400e;">Touch n Go / online</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase tracking-widest mb-3"
                            style="color: #64748b;">Enter Amount (RM)</p>
                        <input type="number" step="0.01" name="ewallet" id="ewallet"
                            min="0" required placeholder="0.00"
                            class="w-full rounded-xl px-4 py-3 font-bold text-center focus:outline-none focus:ring-2 transition"
                            style="background-color: #f8fafc; border: 1px solid #e2e8f0; color: #0f172a; font-size: 24px;">
                    </div>
                </div>

            </div>

            {{-- Total + Submit Row --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color: #94a3b8;">
                        Total Sales Today
                    </p>
                    <p class="text-3xl font-bold text-slate-800" id="total-preview">RM 0.00</p>
                    <p class="text-xs mt-1" style="color: #94a3b8;">Cash + Card + E-Wallet</p>
                </div>
                <button type="submit"
                    class="px-12 py-4 rounded-xl text-sm font-bold uppercase tracking-widest transition-all active:scale-95"
                    style="background-color: #1a1a2e; color: #10b981; min-width: 220px;"
                    onmouseover="this.style.backgroundColor='#2d2d4e';"
                    onmouseout="this.style.backgroundColor='#1a1a2e';">
                    Submit Sales
                </button>
            </div>

        </form>

    @endif
</div>

{{-- Live total calculator + validation --}}
<script>
    const cash    = document.getElementById('cash');
    const card    = document.getElementById('card');
    const ewallet = document.getElementById('ewallet');
    const total   = document.getElementById('total-preview');

    function updateTotal() {
        if (!cash) return;
        const sum = (parseFloat(cash.value)    || 0)
                  + (parseFloat(card.value)    || 0)
                  + (parseFloat(ewallet.value) || 0);
        total.innerText = 'RM ' + sum.toFixed(2);
    }

    if (cash)    cash.addEventListener('input', updateTotal);
    if (card)    card.addEventListener('input', updateTotal);
    if (ewallet) ewallet.addEventListener('input', updateTotal);

    document.getElementById('sales-form').addEventListener('submit', function(e) {
        const cashVal    = parseFloat(cash.value) || 0;
        const cardVal    = parseFloat(card.value) || 0;
        const ewalletVal = parseFloat(ewallet.value) || 0;

        if (cashVal < 0 || cardVal < 0 || ewalletVal < 0) {
            e.preventDefault();
            alert('All payment amounts must be 0 or greater. Negative values are not allowed!');
            return false;
        }

        if (cashVal === 0 && cardVal === 0 && ewalletVal === 0) {
            e.preventDefault();
            alert('Please enter at least one payment amount before submitting!');
            return false;
        }
    });
</script>

@endsection