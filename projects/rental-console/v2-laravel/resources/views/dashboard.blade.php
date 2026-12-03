{{-- Responsive dashboard charts: 30-day transactions, current rental states, and console condition. --}}
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div><div class="text-success small fw-bold">CONTROL CENTER</div><h1 class="h2">Dashboard operasional</h1><p class="text-secondary mb-0">Pantau unit, penyewa, transaksi, dan kondisi console.</p></div>
    <div class="dashboard-actions">
        <form method="get" action="{{ route('dashboard') }}" class="dashboard-period-form">
            <label for="chart-period" class="mb-0 text-nowrap">Periode grafik</label>
            <select class="form-select dashboard-control" id="chart-period" name="period">
                @foreach($periodOptions as $days => $label)<option value="{{ $days }}" @selected($period === $days)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn btn-outline-primary dashboard-control">Tampilkan</button>
        </form>
        <a class="btn btn-outline-primary fw-bold dashboard-control d-inline-flex align-items-center justify-content-center text-center text-nowrap" href="{{ route('unit-status') }}">Cek Rental Status</a>
        <a class="btn btn-success fw-bold dashboard-control d-inline-flex align-items-center justify-content-center text-center text-nowrap" href="{{ route('rentals.create') }}">+ Rental baru</a>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach([
        ['Total unit', $stats['units']],
        ['Unit tersedia', $stats['available']],
        ['Sedang disewa', $stats['active']],
        ['Total penyewa', $stats['customers']],
        ['Rental · '.$periodLabel, $stats['period_rentals']],
        ['Nilai rental · '.$periodLabel, 'Rp '.number_format($stats['period_revenue'],0,',','.')],
    ] as [$label, $value])
        <div class="col-6 col-xl-2"><div class="card p-3 h-100"><small class="text-secondary">{{ $label }}</small><div class="h3 mb-0 mt-2">{{ $value }}</div></div></div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
        <div class="card p-4 h-100">
            <h2 class="h5">Jumlah rental · {{ $periodLabel }}</h2>
            <div class="chart-wrap"><canvas id="rentalTrendChart" aria-label="Grafik jumlah rental selama {{ $periodLabel }}" role="img"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card p-4 h-100">
            <h2 class="h5">Status rental saat ini</h2>
            <div class="chart-wrap chart-wrap-doughnut"><canvas id="rentalStatusChart" aria-label="Grafik status rental" role="img"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-8">
        <div class="card p-4 h-100">
            <h2 class="h5">Nilai rental · {{ $periodLabel }}</h2>
            <div class="chart-wrap"><canvas id="rentalRevenueChart" aria-label="Grafik nilai rental selama {{ $periodLabel }}" role="img"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card p-4 h-100">
            <h2 class="h5">Kondisi console</h2>
            <div class="chart-wrap chart-wrap-doughnut"><canvas id="consoleConditionChart" aria-label="Grafik kondisi unit console" role="img"></canvas></div>
        </div>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h5 mb-0">Transaksi terbaru</h2><a href="{{ route('rentals.index') }}">Lihat semua</a></div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Penyewa</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
            @forelse($recent as $rental)
                <tr><td><a href="{{ route('rentals.show', $rental->id) }}">{{ $rental->rental_code }}</a></td><td>{{ $rental->full_name }}</td><td>{{ ucfirst($rental->rental_status) }}</td><td>Rp {{ number_format($rental->grand_total,0,',','.') }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-secondary">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('head')
<style>
    .dashboard-actions, .dashboard-period-form { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .dashboard-actions { justify-content: flex-end; }
    .dashboard-period-form { margin: 0; }
    .dashboard-control { min-height: 42px; }
    .dashboard-period-form .form-select { width: 150px; }
    .chart-wrap { position: relative; min-height: 280px; height: 34vh; max-height: 390px; }
    .chart-wrap-doughnut { height: 34vh; max-height: 360px; }
    @media (max-width: 575.98px) { .chart-wrap, .chart-wrap-doughnut { height: 300px; } }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($bucketLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    const rentalCounts = @json($dailyCounts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    const revenue = @json($dailyRevenue, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    const statusKeys = @json($statusChartKeys);
    const statusValues = @json($statusChartValues);
    const statusNames = { reserved: 'Reservasi', active: 'Aktif', overdue: 'Terlambat', returned: 'Dikembalikan', cancelled: 'Dibatalkan' };
    const conditionKeys = @json($conditionChartKeys);
    const conditionValues = @json($conditionChartValues);
    const conditionNames = { excellent: 'Sangat baik', good: 'Baik', fair: 'Cukup', maintenance: 'Perawatan', damaged: 'Rusak' };
    const palette = ['#087f6b', '#f4a62a', '#dc3545', '#4975c7', '#8a63d2', '#20a4a4'];

    new Chart(document.getElementById('rentalTrendChart'), {
        type: 'line',
        data: { labels, datasets: [{ label: 'Jumlah rental', data: rentalCounts, borderColor: '#087f6b', backgroundColor: 'rgba(8,127,107,.12)', fill: true, tension: .28, pointRadius: 2 }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('rentalRevenueChart'), {
        type: 'bar',
        data: { labels, datasets: [{ label: 'Nilai rental (Rp)', data: revenue, backgroundColor: '#5a83d7', borderRadius: 4 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { callback: value => 'Rp ' + Number(value).toLocaleString('id-ID') } } },
            plugins: { tooltip: { callbacks: { label: context => 'Rp ' + Number(context.raw).toLocaleString('id-ID') } } }
        }
    });

    new Chart(document.getElementById('rentalStatusChart'), {
        type: 'doughnut',
        data: { labels: statusKeys.map(key => statusNames[key] || key), datasets: [{ data: statusValues, backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('consoleConditionChart'), {
        type: 'bar',
        data: { labels: conditionKeys.map(key => conditionNames[key] || key), datasets: [{ label: 'Jumlah unit', data: conditionValues, backgroundColor: '#0b8976', borderRadius: 4 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
