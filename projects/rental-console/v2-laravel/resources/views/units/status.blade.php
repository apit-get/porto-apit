{{-- Read-only live status view; inventory edits are available through the management page. --}}
@extends('layouts.app')
@section('title', 'Status Sewa')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div><div class="text-success small fw-bold">UNIT AVAILABILITY</div><h1 class="h2">Status sewa console</h1><p class="text-secondary">Lihat unit yang sedang disewa dan yang belum disewa.</p></div>
    <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="{{ route('units.index') }}">Kelola inventaris</a><a class="btn btn-success" href="{{ route('rentals.create') }}">+ Rental baru</a></div>
</div>
<div class="row g-3 mb-3">
    @foreach(['rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'] as $key=>$label)
        <div class="col-6 col-xl-3"><div class="card p-3"><small class="text-secondary">{{ $label }}</small><strong class="h2 mb-0">{{ $counts[$key] ?? 0 }}</strong></div></div>
    @endforeach
</div>
<div class="card p-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['all'=>'Semua','rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'] as $key=>$label)
            <a class="btn btn-sm {{ $filter === $key ? 'btn-success' : 'btn-outline-secondary' }}" href="{{ route('unit-status', array_merge(request()->query(), ['status'=>$key, 'page'=>1])) }}">{{ $label }}</a>
        @endforeach
    </div>
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['asset_code'=>'Kode unit','type_name'=>'Jenis console','condition_status'=>'Kondisi','availability_status'=>'Status','customer_name'=>'Nama penyewa','due_at'=>'Jatuh tempo']])
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Kode unit</th><th>Console</th><th>Kondisi</th><th>Status</th><th>Penyewa/transaksi</th><th>Jatuh tempo</th></tr></thead>
            <tbody>
            @forelse($units as $unit)
                <tr>
                    <td>{{ $unit->asset_code }}</td><td>{{ $unit->type_name }}</td><td>{{ ucfirst($unit->condition_status) }}</td>
                    <td><span class="badge text-bg-{{ $unit->availability_status === 'rented' ? 'warning' : ($unit->availability_status === 'available' ? 'success' : ($unit->availability_status === 'maintenance' ? 'info' : 'secondary')) }}">{{ ['rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'][$unit->availability_status] }}</span></td>
                    <td>@if($unit->rental_id)<a href="{{ route('rentals.show', $unit->rental_id) }}">{{ $unit->customer_name }} · {{ $unit->rental_code }}</a>@else—@endif</td>
                    <td>{{ $unit->due_at ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-secondary">Belum ada unit.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $units->links() }}
</div>
@endsection
