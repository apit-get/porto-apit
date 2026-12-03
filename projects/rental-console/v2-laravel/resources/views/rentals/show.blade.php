{{-- Rental detail, immutable payment history, supported lifecycle actions, and print links. --}}
@extends('layouts.app')
@section('title', 'Detail rental')
@section('content')
@php
    $balance = (float) $rental->grand_total - (float) $rental->amount_paid;
    $editable = in_array($rental->rental_status, ['active', 'overdue'], true)
        && (float) $rental->amount_paid <= 0
        && $payments->isEmpty();
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h2">{{ $rental->rental_code }}</h1>
        <p class="text-secondary">{{ ucfirst($rental->rental_status) }} · dibuat oleh {{ $rental->staff_name }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($editable)
            <a class="btn btn-outline-primary" href="{{ route('rentals.edit', $rental->id) }}">Ubah rental</a>
            <form method="post" action="{{ route('rentals.cancel', $rental->id) }}" onsubmit="return confirm('Batalkan rental yang belum dibayar? Unit akan dilepas.')">
                @csrf<button class="btn btn-outline-danger">Batalkan rental</button>
            </form>
        @endif
        <a target="_blank" rel="noopener" class="btn btn-outline-secondary" href="{{ route('rentals.print', [$rental->id, 'invoice']) }}">Cetak invoice</a>
        <a target="_blank" rel="noopener" class="btn btn-success" href="{{ route('rentals.print', [$rental->id, 'receipt']) }}">Cetak bukti bayar</a>
    </div>
</div>
<div class="card p-4 mb-3">
    <h2 class="h5">Penyewa</h2>
    <p><strong>{{ $rental->full_name }}</strong> · {{ $rental->phone }}<br>{{ $rental->address }}</p>
    <h2 class="h5 mt-3">Rincian sewa</h2>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Console</th><th>Unit</th><th>Durasi</th><th>Tarif</th><th>Total</th></tr></thead>
            <tbody>
            @foreach($items as $item)
                <tr><td>{{ $item->type_name }}</td><td>{{ $item->asset_code }}</td><td>{{ (int)$item->quantity }} {{ $item->billing_unit === 'day' ? 'hari' : 'jam' }}</td><td>Rp {{ number_format($item->unit_rate,0,',','.') }}</td><td>Rp {{ number_format($item->line_total,0,',','.') }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="ms-auto col-md-5">
        @foreach(['subtotal'=>'Subtotal','deposit_amount'=>'Deposit','late_fee'=>'Denda/tambahan durasi','grand_total'=>'Total tagihan','amount_paid'=>'Sudah dibayar'] as $key=>$label)
            <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $label }}</span><strong>Rp {{ number_format($rental->$key,0,',','.') }}</strong></div>
        @endforeach
        <div class="d-flex justify-content-between py-2"><span>Sisa</span><strong>Rp {{ number_format($balance,0,',','.') }}</strong></div>
    </div>
    <p class="mt-3">Mulai: {{ $rental->started_at }} · Jatuh tempo: {{ $rental->due_at }} · Kembali: {{ $rental->returned_at ?: '—' }}</p>
</div>

<div class="card p-4 mb-3">
    <h2 class="h5">Riwayat pembayaran</h2>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead><tr><th>Tanggal</th><th>Metode</th><th>Referensi</th><th>Catatan</th><th>Nominal</th></tr></thead>
            <tbody>
            @forelse($payments as $payment)
                <tr><td>{{ $payment->paid_at }}</td><td>{{ strtoupper($payment->payment_method) }}</td><td>{{ $payment->reference_number ?: '—' }}</td><td>{{ $payment->notes ?: '—' }}</td><td>Rp {{ number_format($payment->amount,0,',','.') }}</td></tr>
            @empty
                <tr><td colspan="5" class="text-secondary">Belum ada pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <small class="text-secondary">Pembayaran tidak dapat diedit atau dihapus agar jejak keuangan tetap utuh.</small>
</div>

@if(in_array($rental->rental_status, ['active', 'overdue'], true))
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <h2 class="h5">Catat pembayaran</h2>
            <form method="post" action="{{ route('rentals.payment', $rental->id) }}" class="row g-2">
                @csrf
                <div class="col-md-4"><label class="form-label">Nominal</label><input class="form-control" type="number" name="amount" min="1" step="1" placeholder="Rupiah" required></div>
                <div class="col-md-4"><label class="form-label">Metode</label><select class="form-select" name="payment_method">@foreach(['cash'=>'Tunai','transfer'=>'Transfer','qris'=>'QRIS','debit'=>'Debit','other'=>'Lainnya'] as $key=>$value)<option value="{{ $key }}">{{ $value }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Referensi (opsional)</label><input class="form-control" name="reference_number" maxlength="100"></div>
                <div class="col-12"><label class="form-label">Catatan (opsional)</label><input class="form-control" name="notes" maxlength="255"></div>
                <div class="col-12"><button class="btn btn-success">Simpan pembayaran</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h2 class="h5">Pengembalian</h2>
            <p class="text-secondary">Pengembalian menghitung durasi per blok jam/24 jam dan melepas unit.</p>
            <form method="post" action="{{ route('rentals.return', $rental->id) }}" onsubmit="return confirm('Proses pengembalian unit?')">
                @csrf<button class="btn btn-danger">Tandai unit dikembalikan</button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
