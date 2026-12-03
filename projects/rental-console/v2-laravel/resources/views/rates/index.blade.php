{{-- Rate CRUD; referenced rate cards cannot be deleted to keep invoice history. --}}
@extends('layouts.app')
@section('title', 'Tarif')
@section('content')
<h1 class="h2 mb-3">Tarif rental</h1>
<div class="card p-4 mb-3">
    <h2 class="h5">Tambah / revisi tarif aktif</h2>
    <form method="post" action="{{ route('rates.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label">Jenis console</label><select name="console_type_id" class="form-select" required>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->type_name }}</option>@endforeach</select></div>
        @foreach(['hourly_rate'=>'Tarif per jam','daily_rate'=>'Tarif per 24 jam','late_hourly_rate'=>'Denda per jam','deposit_amount'=>'Deposit'] as $name=>$label)
            <div class="col-md-2"><label class="form-label">{{ $label }}</label><input class="form-control" type="number" name="{{ $name }}" min="0" step="100" required></div>
        @endforeach
        <div><button class="btn btn-success">Simpan tarif</button></div>
    </form>
</div>
<div class="card p-4">
    <p class="text-secondary">Riwayat tarif tetap ditampilkan. Tarif yang sudah dipakai transaksi tidak dapat dihapus; rincian transaksi menyimpan snapshot harga.</p>
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['type_name'=>'Jenis console','hourly_rate'=>'Tarif per jam','daily_rate'=>'Tarif per 24 jam','late_hourly_rate'=>'Denda per jam','deposit_amount'=>'Deposit','effective_from'=>'Berlaku mulai','effective_until'=>'Berlaku sampai','is_active'=>'Status']])
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Console</th><th>Tarif/jam</th><th>Tarif/24 jam</th><th>Denda/jam</th><th>Deposit</th><th>Masa berlaku</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($rates as $rate)
                <tr>
                    <td>{{ $rate->type_name }}</td>
                    <td>Rp {{ number_format($rate->hourly_rate,0,',','.') }}</td>
                    <td>Rp {{ number_format($rate->daily_rate,0,',','.') }}</td>
                    <td>Rp {{ number_format($rate->late_hourly_rate,0,',','.') }}</td>
                    <td>Rp {{ number_format($rate->deposit_amount,0,',','.') }}</td>
                    <td>{{ $rate->effective_from }} — {{ $rate->effective_until ?: 'sekarang' }}</td>
                    <td>{{ $rate->is_active ? 'Aktif' : 'Arsip' }}</td>
                    <td>
                        <details>
                            <summary class="btn btn-sm btn-outline-primary">Ubah</summary>
                            <form method="post" action="{{ route('rates.update', $rate->id) }}" class="row g-2 mt-2">
                                @csrf<input type="hidden" name="console_type_id" value="{{ $rate->console_type_id }}">
                                @foreach(['hourly_rate'=>'Per jam','daily_rate'=>'Per 24 jam','late_hourly_rate'=>'Denda/jam','deposit_amount'=>'Deposit'] as $name=>$label)
                                    <div class="col-12"><label class="form-label">{{ $label }}</label><input class="form-control" type="number" name="{{ $name }}" min="0" step="100" value="{{ $rate->$name }}" required></div>
                                @endforeach
                                <div class="col-12"><button class="btn btn-primary btn-sm">Simpan tarif</button></div>
                            </form>
                        </details>
                        @if(!$rate->is_active)
                        <form method="post" action="{{ route('rates.destroy', $rate->id) }}" class="mt-2" onsubmit="return confirm('Hapus tarif arsip yang belum dipakai?')">
                            @csrf<button class="btn btn-sm btn-outline-danger">Hapus arsip</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada tarif.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $rates->links() }}
</div>
@endsection
