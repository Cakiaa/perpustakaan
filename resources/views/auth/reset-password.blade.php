@extends('layouts.auth')
@section('title', 'Reset Password')

@section('content')
<h4 class="fw-bold text-center mb-1">Reset Password</h4>
<p class="text-center text-muted mb-4" style="font-size:0.875rem">Masukkan password baru untuk akun Anda.</p>

<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
        <label class="form-label">Alamat Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
        </div>
        @error('email')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
        </div>
        @error('password')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
        <label class="form-label">Konfirmasi Password Baru</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-muted"></i></span>
            <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
        </div>
        @error('password_confirmation')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-shield-check me-1"></i>Reset Password</button>
</form>
@endsection
