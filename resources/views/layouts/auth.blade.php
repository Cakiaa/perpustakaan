<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — {{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height:100vh;background:linear-gradient(135deg,#0D2D5E 0%,#071A30 60%,#040E1C 100%);display:flex;align-items:center;justify-content:center;padding:1rem">

<div style="width:100%;max-width:420px">
    <!-- Logo -->
    <div class="text-center mb-4">
        @if(file_exists(public_path('images/logo-smamita-wide.png')))
            <img src="{{ asset('images/logo-smamita-wide.png') }}" alt="SMAMITA" style="height:90px;object-fit:contain;margin:0 auto 0.75rem;display:block">
        @elseif(file_exists(public_path('images/logo-smamita.png')))
            <img src="{{ asset('images/logo-smamita.png') }}" alt="SMAMITA" style="height:72px;object-fit:contain;margin:0 auto 1rem;display:block">
        @else
            <div style="width:64px;height:64px;background:linear-gradient(135deg,#F0921A,#C97510);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.75rem;color:white;margin:0 auto 1rem">
                <i class="bi bi-book-half"></i>
            </div>
        @endif
        <h2 style="color:#f1f5f9;font-size:1.25rem;font-weight:800;margin:0">{{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</h2>
        <div style="color:#7AAAD4;font-size:0.82rem">{{ \App\Models\Setting::get('school_name', 'Sekolah') }}</div>
    </div>

    <!-- Card -->
    <div style="background:#fff;border-radius:16px;padding:2rem;box-shadow:0 25px 50px rgba(0,0,0,0.3)">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('status'))
        <div class="alert alert-success mb-4">{{ session('status') }}</div>
        @endif

        @yield('content')
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('opac.index') }}" style="color:#64748b;font-size:0.82rem;text-decoration:none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
        </a>
    </div>
</div>

</body>
</html>
