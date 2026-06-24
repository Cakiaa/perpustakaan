@extends('layouts.auth')
@section('title', 'Konfirmasi Password')

@section('content')
<div class="text-center mb-4">
    <div style="width:48px;height:48px;background:#fef3c7;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#d97706;margin:0 auto 1rem">
        <i class="bi bi-shield-lock"></i>
    </div>
    <h4 class="fw-bold mb-2">Konfirmasi Password</h4>
    <p class="text-muted" style="font-size:0.875rem">Area ini memerlukan konfirmasi password untuk melanjutkan.</p>
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="mb-4">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
        </div>
        @error('password')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i>Konfirmasi</button>
</form>
@endsection
