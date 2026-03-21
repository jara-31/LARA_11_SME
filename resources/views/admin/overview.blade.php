@extends('layouts.app')

@section('page_title', 'System Overview')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Performance Overview</h1>
    <p class="text-slate-400 text-sm mt-1">Real-time sales monitoring for today, {{ now()->format('d M Y') }}</p>
</div>

{{-- Today's Revenue Card --}}
<div class="mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Today's Total Revenue</p>
            <h3 class="text-4xl font-bold" style="color: #059669;">
                <span class="text-xl font-bold mr-1">RM</span>{{ number_format($totalRevenue, 2) }}
            </h3>
        </div>
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background-color: #d1fae5;">
            💰
        </div>
    </div>
</div>

{{-- Cash / Card / E-Wallet Summary --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="rounded-2xl border p-5" style="background-color: #d1fae5; border-color: #6ee7b7;">
        <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #065f46;">Total Cash</p>
        <p class="text-2xl font-bold" style="color: #064e3b;">RM {{ number_format($totalCash ?? 0, 2) }}</p>
    </div>
    <div class="rounded-2xl border p-5" style="background-color: #ede9fe; border-color: #c4b5fd;">
        <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #4c1d95;">Total Card</p>
        <p class="text-2xl font-bold" style="color: #3b0764;">RM {{ number_format($totalCard ?? 0, 2) }}</p>
    </div>
    <div class="rounded-2xl border p-5" style="background-color: #fef3c7; border-color: #fcd34d;">
        <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: #78350f;">Total E-Wallet</p>
        <p class="text-2xl font-bold" style="color: #451a03;">RM {{ number_format($totalEWallet ?? 0, 2) }}</p>
    </div>
</div>

{{-- Sales Chart --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="font-bold text-slate-800">Daily Sales Performance</h3>
            <p class="text-xs text-slate-400 mt-1">Sales volume tracked by day</p>
        </div>
        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full border" style="background-color: #d1fae5; border-color: #6ee7b7;">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background-color: #10b981;"></span>
                <span class="relative inline-flex rounded-full h-2 w-2" style="background-color: #10b981;"></span>
            </span>
            <span class="text-xs font-bold uppercase tracking-wider" style="color: #065f46;">Live Monitoring</span>
        </div>
    </div>
    <div class="h-80">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#10b981');
    gradient.addColorStop(1, '#6ee7b7');

    const chartLabels = {!! json_encode(array_keys($chartData->toArray())) !!};
    const chartValues = {!! json_encode(array_values($chartData->toArray())) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels.length ? chartLabels : ['No Sales Yet'],
            datasets: [{
                label: 'Revenue (RM)',
                data: chartValues.length ? chartValues : [0],
                backgroundColor: gradient,
                borderRadius: 10,
                hoverBackgroundColor: '#059669',
                maxBarThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1a2e',
                    padding: 12,
                    titleFont: { size: 13, weight: 'bold' },
                    callbacks: {
                        label: function(context) {
                            return ' RM ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: '#f1f5f9', drawBorder: false },
                    ticks: {
                        font: { weight: 'bold' },
                        color: '#94a3b8',
                        callback: function(value) { return 'RM' + value; }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: 'bold' }, color: '#94a3b8' }
                }
            }
        }
    });
});
</script>

@endsection