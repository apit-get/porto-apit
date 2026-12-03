{{-- Forgot password page; reset is authorized only with a private key set by the administrator. --}}
@extends('layouts.app')
@section('title', 'Reset password')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4">
            <div class="text-success small fw-bold">PEMULIHAN AKUN</div>
            <h1 class="h3 mt-2">Reset password</h1>
            <p class="text-secondary">Masukkan username dan kode reset privat yang dikonfigurasi administrator.</p>
            <form method="post" action="{{ route('password.reset.submit') }}">
                @csrf
                <label class="form-label" for="username">Username</label>
                <input class="form-control mb-3" id="username" name="username" value="{{ old('username') }}" maxlength="60" required autofocus>
                <label class="form-label" for="reset_key">Kode reset</label>
                <input class="form-control mb-3" id="reset_key" name="reset_key" type="password" autocomplete="off" required>
                <label class="form-label" for="password">Password baru (minimal 12 karakter)</label>
                <input class="form-control mb-3" id="password" name="password" type="password" minlength="12" autocomplete="new-password" required>
                <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                <input class="form-control mb-3" id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required>
                <button class="btn btn-success w-100">Simpan password baru</button>
            </form>
            <a class="text-center mt-3" href="{{ route('login') }}">Kembali ke login</a>
        </div>
    </div>
</div>
@endsection
