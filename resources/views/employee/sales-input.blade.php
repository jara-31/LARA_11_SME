@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-8 px-4">
        @if($alreadySubmittedToday)
            <div class="bg-white p-12 rounded-3xl shadow-xl border border-emerald-100 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-slate-800 mb-2">Sales Recorded!</h2>
                <p class="text-slate-500 mb-8">Great job! The end-of-day sales for today have already been successfully submitted.</p>
                <div class="inline-block px-6 py-2 bg-slate-50 text-slate-400 rounded-full text-sm font-bold uppercase tracking-widest border border-slate-100">
                    Locked for today
                </div>
            </div>
        @else
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">End of Day Sales Entry</h2>
                
                <form action="{{ route('sales.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">💵 CASH (RM)</label>
                            <input type="number" step="0.01" name="cash" required class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">💳 CARD (RM)</label>
                            <input type="number" step="0.01" name="card" required class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">📱 E-WALLET (RM)</label>
                            <input type="number" step="0.01" name="ewallet" required class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>

                    <button type="submit" style="background-color: #10b981; color: white; width: 100%; padding: 15px; border-radius: 12px; font-weight: bold; border: none; cursor: pointer; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        SUBMIT SALES
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection