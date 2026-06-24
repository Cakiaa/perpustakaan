@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<h4 class="fw-bold text-center mb-1" style="color:#0f172a">Selamat Datang</h4>
<p class="text-center text-muted mb-4" style="font-size:0.875rem">Masuk ke sistem perpustakaan</p>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required autofocus>
        </div>
        @error('email')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" id="passwordInput" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
            <button type="button" class="input-group-text bg-white border-start-0" onclick="togglePass()"><i class="bi bi-eye" id="eyeIcon"></i></button>
        </div>
        @error('password')<div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <label class="d-flex align-items-center gap-2 mb-0 cursor-pointer" style="font-size:0.85rem">
            <input type="checkbox" name="remember" class="form-check-input">
            Ingat saya
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="font-size:0.85rem;color:#6366f1;text-decoration:none">Lupa password?</a>
        @endif
    </div>

    <button type="submit" class="btn btn-primary w-100" style="padding:0.65rem">
        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
    </button>
</form>

<div class="mt-4 p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
    <div style="font-size:0.78rem;color:#64748b;font-weight:600;text-transform:uppercase;margin-bottom:0.5rem">Demo Akun</div>
    <div style="font-size:0.78rem;color:#374151">
        <div><i class="bi bi-shield-fill me-1" style="color:#006633"></i><strong>Super Admin:</strong> admin@perpustakaan.sch.id</div>
        <div><i class="bi bi-person-badge me-1" style="color:#F5A623"></i><strong>Petugas:</strong> petugas@perpustakaan.sch.id</div>
        <div style="color:#94a3b8;margin-top:0.25rem">Password: password</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text'; icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password'; icon.className = 'bi bi-eye';
    }
}
</script>
@endpush
