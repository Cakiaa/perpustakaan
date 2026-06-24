@extends('layouts.auth')
@section('title', 'Verifikasi Email')

@section('content')
<div class="text-center mb-4">
    <div style="width:48px;height:48px;background:#dcfce7;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#16a34a;margin:0 auto 1rem">
        <i class="bi bi-envelope-check"></i>
    </div>
    <h4 class="fw-bold mb-2">Verifikasi Email Anda</h4>
    <p class="text-muted" style="font-size:0.875rem">Kami telah mengirimkan link verifikasi ke email Anda. Silakan cek inbox Anda.</p>
</div>

@if(session('status') == 'verification-link-sent')
<div class="alert alert-success mb-4">
    <i class="bi bi-check-circle me-2"></i>Link verifikasi baru telah dikirim ke email Anda.
</div>
@endif

<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="btn btn-primary w-100 mb-3"><i class="bi bi-envelope me-1"></i>Kirim Ulang Email Verifikasi</button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
</form>
@endsection
