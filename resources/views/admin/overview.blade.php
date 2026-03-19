@extends('layouts.app')

@section('page_title', 'System Overview')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Performance Overview</h1>
    <p class="text-slate-500 font-medium">Real-time sales monitoring for today, {{ now()->format('d M Y') }}</p>
</div>

<div class="mb-8">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-emerald-100 flex items-center justify-between relative overflow-hidden group">
        <div class="absolute right-0 top-0 opacity-[0.03] pointer-events-none group-hover:scale-110 transition-transform duration-700">
             <span class="text-[12rem]">💰</span>
        </div>
        
        <div class="relative z-10">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Today's Total Revenue</p>
            <h3 class="text-5xl font-black text-emerald-600 tracking-tighter">
                <span class="text-2xl font-bold mr-1">RM</span>{{ number_format($totalRevenue, 2) }}
            </h3>
        </div>
        <div class="hidden md:flex w-16 h-16 bg-emerald-50 rounded-2xl items-center justify-center text-3xl shadow-inner">
            💰
        </div>
    </div>
</div>

<div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h3 class="font-bold text-slate-800 text-lg">Hourly Sales Performance</h3>
            <p class="text-xs text-slate-400 font-medium">Sales volume tracked by the hour</p>
        </div>
        <div class="flex items-center space-x-2 px-3 py-1.5 bg-emerald-50 rounded-full border border-emerald-100">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">Live Monitoring</span>
        </div>
    </div>
    <div class="h-80">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Gradient for the bars to make it look premium
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, '#10b981');
        gradient.addColorStop(1, '#059669');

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
                    borderRadius: 12,
                    hoverBackgroundColor: '#047857',
                    maxBarThickness: 60 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 14, weight: 'bold' },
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
                        ticks: {
                            font: { weight: 'bold' },
                            color: '#94a3b8'
                        }
                    }
                }
            }
        });
    });
</script>
@endsection