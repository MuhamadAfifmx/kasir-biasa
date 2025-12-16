@extends('layouts.admin')

@section('content')
<h2 class="text-lg font-semibold mb-5 text-emerald-300 flex items-center gap-2">
    📊 <span>Dashboard Mingguan</span>
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-slate-800 rounded-xl p-5 shadow text-white">
        <h3 class="text-sm font-semibold mb-2">Total Pendapatan Minggu Ini</h3>
        <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($weeklyRevenue) }}</p>
    </div>
    <div class="bg-slate-800 rounded-xl p-5 shadow text-white">
        <h3 class="text-sm font-semibold mb-2">Total Produk Terjual</h3>
        <p class="text-2xl font-bold text-emerald-400">{{ number_format($weeklyProductsSold) }}</p>
    </div>
</div>

<div class="bg-slate-900 rounded-2xl shadow p-5 mb-6">
    <canvas id="weeklyChart" class="w-full h-64"></canvas>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');

// Gradient for revenue
const gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
gradientRevenue.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
gradientRevenue.addColorStop(1, 'rgba(16, 185, 129, 0.05)');

// Gradient for products
const gradientProducts = ctx.createLinearGradient(0, 0, 0, 400);
gradientProducts.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
gradientProducts.addColorStop(1, 'rgba(59, 130, 246, 0.05)');

const labels = {!! json_encode($chartData->pluck('date')) !!};
const revenueData = {!! json_encode($chartData->pluck('revenue')) !!};
const productsData = {!! json_encode($chartData->pluck('totalProducts')) !!};

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Pendapatan',
                data: revenueData,
                yAxisID: 'yLeft',
                borderColor: '#10B981',
                backgroundColor: gradientRevenue,
                fill: true,
                tension: 0.6, // lebih melengkung
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#10B981',
                borderWidth: 3
            },
            {
                label: 'Produk Terjual',
                data: productsData,
                yAxisID: 'yRight',
                borderColor: '#3B82F6',
                backgroundColor: gradientProducts,
                fill: true,
                tension: 0.6,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#3B82F6',
                borderWidth: 3
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { 
                position: 'top', 
                labels: { color: '#ffffff', font: { weight: 'bold' } } 
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: '#1E293B',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                callbacks: {
                    label: function(context) {
                        if(context.dataset.label === 'Pendapatan'){
                            return 'Rp ' + context.raw.toLocaleString();
                        } else {
                            return context.raw + ' pcs';
                        }
                    }
                }
            }
        },
        scales: {
            x: { 
                ticks: { color: '#ffffff', font: { weight: 'bold' } },
                grid: { color: 'rgba(255,255,255,0.05)' } 
            },
            yLeft: { 
                type: 'linear',
                position: 'left',
                ticks: { 
                    color: '#ffffff',
                    callback: value => 'Rp ' + value.toLocaleString()
                },
                grid: { color: 'rgba(255,255,255,0.05)' }
            },
            yRight: {
                type: 'linear',
                position: 'right',
                ticks: { color: '#ffffff' },
                grid: { drawOnChartArea: false }
            }
        },
        onClick: (evt, elements) => {
            if(elements.length > 0){
                const index = elements[0].index;
                const date = labels[index];
                window.location.href = `/admin/transactions/${date}`;
            }
        }
    }
});
</script>
@endsection
