{{-- Customer CRUD; identity uploads remain private and optional for fictional demo records. --}}
@extends('layouts.app')
@section('title', 'Penyewa')
@section('content')
<h1 class="h2 mb-3">Data penyewa</h1>
<div class="card p-4 mb-3">
    <h2 class="h5">Tambah penyewa</h2>
    <form method="post" enctype="multipart/form-data" action="{{ route('customers.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label">Nama lengkap</label><input class="form-control" name="full_name" maxlength="120" required></div>
        <div class="col-md-6"><label class="form-label">Telepon</label><input class="form-control" name="phone" maxlength="30" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email"></div>
        <div class="col-md-6"><label class="form-label">Jenis identitas</label><select class="form-select" name="identity_type"><option>KTP</option><option>SIM</option><option>PASSPORT</option></select></div>
        <div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="address" rows="2"></textarea></div>
        <div class="col-12"><label class="form-label">Foto identitas (opsional; JPG/PNG maks. 2 MB)</label><input type="file" class="form-control" name="identity_photo" accept="image/jpeg,image/png"></div>
        <div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
        <div><button class="btn btn-success">Simpan penyewa</button></div>
    </form>
</div>
<div class="card p-4">
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['customer_code'=>'Kode penyewa','full_name'=>'Nama','phone'=>'Telepon','email'=>'Email','created_at'=>'Tanggal daftar']])
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Identitas</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->customer_code }}</td><td>{{ $customer->full_name }}</td><td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email ?: '—' }}</td>
                    <td>
                        @if(auth()->user()->role()->value('role_key') === 'admin')
                            @if(str_starts_with($customer->identity_photo_path, 'demo/')) Placeholder
                            @else <a target="_blank" rel="noopener" href="{{ route('customers.identity-photo', $customer->id) }}">Lihat foto</a> @endif
                        @else Terproteksi @endif
                    </td>
                    <td>{{ $customer->created_at }}</td>
                    <td>
                        <details>
                            <summary class="btn btn-sm btn-outline-primary">Ubah</summary>
                            <form method="post" enctype="multipart/form-data" action="{{ route('customers.update', $customer->id) }}" class="row g-2 mt-2">
                                @csrf
                                <div class="col-12"><input class="form-control" name="full_name" value="{{ $customer->full_name }}" required></div>
                                <div class="col-md-6"><input class="form-control" name="phone" value="{{ $customer->phone }}" required></div>
                                <div class="col-md-6"><input class="form-control" type="email" name="email" value="{{ $customer->email }}"></div>
                                <div class="col-md-6"><select class="form-select" name="identity_type">@foreach(['KTP','SIM','PASSPORT'] as $type)<option @selected($type === $customer->identity_type)>{{ $type }}</option>@endforeach</select></div>
                                <div class="col-12"><textarea class="form-control" name="address" rows="2">{{ $customer->address }}</textarea></div>
                                <div class="col-12"><input type="file" class="form-control" name="identity_photo" accept="image/jpeg,image/png"><small class="text-secondary">Kosongkan jika foto tidak diganti.</small></div>
                                <div class="col-12"><textarea class="form-control" name="notes" rows="2">{{ $customer->notes }}</textarea></div>
                                <div class="col-12"><button class="btn btn-primary btn-sm">Simpan perubahan</button></div>
                            </form>
                        </details>
                        <form method="post" action="{{ route('customers.destroy', $customer->id) }}" class="mt-2" onsubmit="return confirm('Hapus penyewa ini? Data dengan riwayat rental akan ditolak.')">
                            @csrf<button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada penyewa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links() }}
</div>
@endsection
