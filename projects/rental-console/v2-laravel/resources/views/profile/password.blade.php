{{-- Password change page for the signed-in user. --}}
@extends('layouts.app')
@section('title', 'Ganti Password')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h2 mb-3">Ganti password</h1>
        <div class="card p-4">
            <p class="text-secondary">Gunakan password minimal 12 karakter. Password baru harus dikonfirmasi.</p>
            <form method="post" action="{{ route('profile.password.update') }}" class="vstack gap-3">
                @csrf
                <div>
                    <label class="form-label" for="current_password">Password saat ini</label>
                    <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                </div>
                <div>
                    <label class="form-label" for="password">Password baru</label>
                    <input class="form-control" id="password" name="password" type="password" minlength="12" autocomplete="new-password" required>
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required>
                </div>
                <button class="btn btn-success align-self-start">Simpan password baru</button>
            </form>
        </div>
    </div>
</div>
@endsection
