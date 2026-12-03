{{-- Admin account CRUD; use the account menu for self-service password changes. --}}
@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<h1 class="h2 mb-3">Pengguna sistem</h1>
<div class="card p-4 mb-3">
    <h2 class="h5">Tambah admin/staff</h2>
    <form method="post" action="{{ route('staff.store') }}" class="row g-3">
        @csrf
        <div class="col-md-3"><label class="form-label">Nama</label><input class="form-control" name="full_name" maxlength="120" required></div>
        <div class="col-md-3"><label class="form-label">Username</label><input class="form-control" name="username" maxlength="60" required></div>
        <div class="col-md-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email"></div>
        <div class="col-md-3"><label class="form-label">Role</label><select class="form-select" name="role_id" required>@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->role_name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Password awal (min. 12 karakter)</label><input type="password" class="form-control" name="password" minlength="12" required autocomplete="new-password"></div>
        <div><button class="btn btn-success">Buat akun</button></div>
    </form>
</div>
<div class="card p-4">
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['full_name'=>'Nama','username'=>'Username','email'=>'Email','role_name'=>'Role','is_active'=>'Status aktif','last_login_at'=>'Login terakhir']])
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aktif</th><th>Login terakhir</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td><td>{{ $user->username }}</td><td>{{ $user->role_name }}</td>
                    <td>{{ $user->is_active ? 'Ya' : 'Tidak' }}</td><td>{{ $user->last_login_at ?: '—' }}</td>
                    <td>
                        <details>
                            <summary class="btn btn-sm btn-outline-primary">Ubah</summary>
                            <form method="post" action="{{ route('staff.update', $user->id) }}" class="row g-2 mt-2">
                                @csrf
                                <div class="col-12"><input class="form-control" name="full_name" value="{{ $user->full_name }}" required></div>
                                <div class="col-12"><input class="form-control" name="username" value="{{ $user->username }}" required></div>
                                <div class="col-12"><input class="form-control" type="email" name="email" value="{{ $user->email }}"></div>
                                <div class="col-md-6"><select class="form-select" name="role_id">@foreach($roles as $role)<option value="{{ $role->id }}" @selected($role->id == $user->role_id)>{{ $role->role_name }}</option>@endforeach</select></div>
                                <div class="col-md-6"><select class="form-select" name="is_active"><option value="1" @selected($user->is_active)>Aktif</option><option value="0" @selected(!$user->is_active)>Nonaktif</option></select></div>
                                <div class="col-12"><label class="form-label">Password baru admin-reset (opsional)</label><input class="form-control" name="new_password" type="password" minlength="12" autocomplete="new-password"><small class="text-secondary">Kosongkan agar tetap sama.</small></div>
                                <div class="col-12"><button class="btn btn-primary btn-sm">Simpan</button></div>
                            </form>
                        </details>
                        @if($user->is_active && $user->id != auth()->id())
                        <form method="post" action="{{ route('staff.destroy', $user->id) }}" class="mt-2" onsubmit="return confirm('Nonaktifkan akun ini? Riwayatnya tetap tersimpan.')">
                            @csrf<button class="btn btn-sm btn-outline-danger">Nonaktifkan</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
