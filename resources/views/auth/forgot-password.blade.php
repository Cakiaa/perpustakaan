@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
<h4 class="fw-bold text-center mb-1">Lupa Password?</h4>
<p class="text-center text-muted mb-4" style="font-size:0.875rem">Masukkan email Anda untuk menerima link reset password.</p>

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Alamat Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
        </div>
        @error('email')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-1"></i>Kirim Link Reset</button>
</form>

<div class="text-center mt-3">
    <a href="{{ route('login') }}" style="font-size:0.85rem;color:#6366f1;text-decoration:none"><i class="bi bi-arrow-left me-1"></i>Kembali Login</a>
</div>
@endsection
