{{-- Inventaris CRUD; old units are deactivated to preserve rental history. --}}
@extends('layouts.app')
@section('title', 'Inventaris')
@section('content')
<h1 class="h2 mb-3">Inventaris console</h1>
@if(auth()->user()->role()->value('role_key') === 'admin')
<div class="card p-4 mb-3">
    <h2 class="h5">Tambah unit</h2>
    <form method="post" action="{{ route('units.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label">Jenis console</label><select name="console_type_id" class="form-select" required>@foreach($types as $type)<option value="{{ $type->id }}">{{ $type->type_name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Kode aset</label><input class="form-control" name="asset_code" maxlength="40" required></div>
        <div class="col-md-4"><label class="form-label">Serial number</label><input class="form-control" name="serial_number" maxlength="120"></div>
        <div class="col-md-4"><label class="form-label">Kondisi</label><select class="form-select" name="condition_status">@foreach(['excellent','good','fair','maintenance','damaged'] as $value)<option value="{{ $value }}">{{ ucfirst($value) }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="availability_status"><option value="available">Tersedia</option><option value="maintenance">Perawatan</option><option value="inactive">Nonaktif</option></select></div>
        <div class="col-md-4"><label class="form-label">Tanggal beli</label><input type="date" class="form-control" name="purchase_date"></div>
        <div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
        <div><button class="btn btn-success">Simpan unit</button></div>
    </form>
</div>
@endif
<div class="card p-4">
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['asset_code'=>'Kode aset','type_name'=>'Jenis console','condition_status'=>'Kondisi','availability_status'=>'Status','serial_number'=>'Serial','purchase_date'=>'Tanggal beli']])
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Aset</th><th>Jenis</th><th>Kondisi</th><th>Status</th><th>Serial</th>@if(auth()->user()->role()->value('role_key') === 'admin')<th>Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse($units as $unit)
                <tr>
                    <td>{{ $unit->asset_code }}</td><td>{{ $unit->type_name }}</td><td>{{ ucfirst($unit->condition_status) }}</td>
                    <td>{{ ['available'=>'Tersedia','rented'=>'Disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'][$unit->availability_status] ?? $unit->availability_status }}</td>
                    <td>{{ $unit->serial_number ?: '—' }}</td>
                    @if(auth()->user()->role()->value('role_key') === 'admin')
                    <td>
                        <details>
                            <summary class="btn btn-sm btn-outline-primary">Ubah</summary>
                            @if($unit->availability_status === 'rented')
                                <p class="small text-secondary mt-2 mb-0">Unit sedang disewa. Edit setelah transaksi dikembalikan.</p>
                            @else
                            <form method="post" action="{{ route('units.update', $unit->id) }}" class="row g-2 mt-2">
                                @csrf
                                <div class="col-12"><select name="console_type_id" class="form-select">@foreach($types as $type)<option value="{{ $type->id }}" @selected($type->id == $unit->console_type_id)>{{ $type->type_name }}</option>@endforeach</select></div>
                                <div class="col-md-6"><label class="form-label">Kode aset</label><input class="form-control" name="asset_code" value="{{ $unit->asset_code }}" required></div>
                                <div class="col-md-6"><label class="form-label">Serial</label><input class="form-control" name="serial_number" value="{{ $unit->serial_number }}"></div>
                                <div class="col-md-6"><select class="form-select" name="condition_status">@foreach(['excellent','good','fair','maintenance','damaged'] as $value)<option value="{{ $value }}" @selected($value === $unit->condition_status)>{{ ucfirst($value) }}</option>@endforeach</select></div>
                                <div class="col-md-6"><select class="form-select" name="availability_status">@foreach(['available'=>'Tersedia','maintenance'=>'Perawatan','inactive'=>'Nonaktif'] as $value=>$label)<option value="{{ $value }}" @selected($value === $unit->availability_status)>{{ $label }}</option>@endforeach</select></div>
                                <div class="col-12"><input type="date" class="form-control" name="purchase_date" value="{{ $unit->purchase_date }}"></div>
                                <div class="col-12"><textarea class="form-control" name="notes" rows="2">{{ $unit->notes }}</textarea></div>
                                <div class="col-12"><button class="btn btn-primary btn-sm">Simpan perubahan</button></div>
                            </form>
                            @endif
                        </details>
                        @if($unit->availability_status !== 'inactive')
                        <form method="post" action="{{ route('units.destroy', $unit->id) }}" class="mt-2" onsubmit="return confirm('Nonaktifkan unit ini? Riwayat rental tetap disimpan.')">
                            @csrf<button class="btn btn-sm btn-outline-danger">Nonaktifkan</button>
                        </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="6">Belum ada unit.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $units->links() }}
</div>
@endsection
