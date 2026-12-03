{{-- Edit only unpaid active rentals; a completed payment locks the invoice values. --}}
@extends('layouts.app')
@section('title', 'Ubah rental')
@section('content')
<h1 class="h2 mb-3">Ubah rental {{ $rental->rental_code }}</h1>
<div class="alert alert-info">Transaksi hanya bisa diubah sebelum ada pembayaran. Rental dengan pembayaran tetap menjaga invoice dan riwayatnya.</div>
<div class="card p-4">
    <form method="post" action="{{ route('rentals.update', $rental->id) }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label">Penyewa</label><select class="form-select" name="customer_id" required>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected($customer->id == $rental->customer_id)>{{ $customer->full_name }} · {{ $customer->customer_code }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Unit tersedia</label><select class="form-select" name="console_unit_id" required>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected($unit->id == $item->console_unit_id)>{{ $unit->type_name }} · {{ $unit->asset_code }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Mulai</label><input type="datetime-local" class="form-control" name="started_at" value="{{ \Illuminate\Support\Carbon::parse($rental->started_at)->format('Y-m-d\TH:i') }}" required></div>
        <div class="col-md-4"><label class="form-label">Mode tarif</label><select class="form-select" name="billing_unit"><option value="hour" @selected($item->billing_unit === 'hour')>Per jam</option><option value="day" @selected($item->billing_unit === 'day')>Per 24 jam</option></select></div>
        <div class="col-md-4"><label class="form-label">Jumlah jam/hari</label><input type="number" class="form-control" name="quantity" min="1" max="720" value="{{ (int)$item->quantity }}" required></div>
        <div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="notes" rows="2">{{ $rental->notes }}</textarea></div>
        <div><button class="btn btn-success">Simpan perubahan</button> <a class="btn btn-outline-secondary" href="{{ route('rentals.show', $rental->id) }}">Kembali</a></div>
    </form>
</div>
@endsection
