@extends('layouts.admin')

@section('title', 'Dashboard Analytics')
@section('header', 'Dashboard & Laporan Penjualan')

@section('content')
    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendapatan (Verified)</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-500">Menunggu Verifikasi</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $waitingVerificationCount }} <span class="text-sm font-normal text-slate-500">pesanan</span></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-500">Total Tiket Terjual</p>
            <p class="text-2xl font-bold text-indigo-600 mt-2">{{ number_format($totalTicketsSold) }} <span class="text-sm font-normal text-slate-500">tiket</span></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-500">Sisa Kuota Keseluruhan</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ number_format($remainingQuota) }} <span class="text-sm font-normal text-slate-500">tiket</span></p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Bar Chart: Pendapatan & Volume per Hari -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Penjualan Tiket per Hari Festival</h3>
                <a href="{{ route('admin.orders.export', ['status' => 'verified']) }}"
                   class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg font-medium transition">
                    Export Excel (.xlsx)
                </a>
            </div>
            <div class="h-72">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart: Distribusi Zona -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-semibold text-slate-800 mb-4">Distribusi per Zona Tiket</h3>
            <div class="h-72 flex items-center justify-center">
                <canvas id="zoneDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: @json($dailyLabels),
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: @json($dailyRevenue),
                        backgroundColor: 'rgba(79, 70, 229, 0.8)',
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Jumlah Tiket Terjual',
                        data: @json($dailyVolume),
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderRadius: 6,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { type: 'linear', position: 'left', beginAtZero: true },
                    y1: { type: 'linear', position: 'right', beginAtZero: true, grid: { drawOnChartArea: false } }
                }
            }
        });

        const zoneCtx = document.getElementById('zoneDistributionChart').getContext('2d');
        new Chart(zoneCtx, {
            type: 'doughnut',
            data: {
                labels: @json($zones),
                datasets: [{
                    data: @json($zoneData),
                    backgroundColor: ['#6366f1', '#f59e0b', '#ec4899'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
@endsection