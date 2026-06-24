<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPAC — {{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- Header -->
<header class="opac-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-smamita.png') }}" alt="SMAMITA" style="height:44px;width:44px;object-fit:contain">
                <div>
                    <div style="color:#f1f5f9;font-weight:700;font-size:1rem">{{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</div>
                    <div style="color:#94a3b8;font-size:0.8rem">{{ \App\Models\Setting::get('school_name', 'Sekolah') }}</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-person-circle me-1"></i>Login Petugas</a>
            </div>
        </div>

        <!-- Hero Search -->
        <div class="opac-hero text-center py-4">
            <h1 class="mb-2">Katalog Online Perpustakaan</h1>
            <p class="mb-4">Temukan buku favoritmu dari koleksi kami</p>
            <form method="GET" action="{{ route('opac.index') }}" class="d-flex gap-2 justify-content-center">
                <div class="input-group" style="max-width:500px">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Cari judul, pengarang, atau ISBN..." value="{{ request('search') }}" style="border-radius:8px 0 0 8px">
                    <button type="submit" class="btn btn-primary" style="border-radius:0 8px 8px 0"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>
</header>

<!-- Category Filter -->
<div style="background:#fff;border-bottom:1px solid #e2e8f0;padding:0.75rem 0;position:sticky;top:0;z-index:100">
    <div class="container">
        <div class="d-flex gap-2 overflow-auto pb-1" style="scrollbar-width:thin">
            <a href="{{ route('opac.index', request()->except('category_id')) }}" class="btn btn-sm {{ !request('category_id') ? 'btn-primary' : 'btn-outline-secondary' }} flex-shrink-0">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('opac.index', array_merge(request()->all(), ['category_id'=>$cat->id])) }}"
               class="btn btn-sm flex-shrink-0 {{ request('category_id')==$cat->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $cat->name }} <span class="badge bg-light text-secondary ms-1">{{ $cat->books_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>

<main class="py-4">
    <div class="container">

        <!-- Featured (only when no search/filter) -->
        @if(!request('search') && !request('category_id'))
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-star-fill text-warning me-2"></i>Koleksi Unggulan</h5>
            </div>
            <div class="row g-3">
                @foreach($featured as $book)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('opac.show', $book) }}" class="text-decoration-none">
                        <div class="book-card">
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" class="book-cover" alt="{{ $book->title }}">
                            @else
                                <div class="book-cover-placeholder"><i class="bi bi-book"></i></div>
                            @endif
                            <div class="p-3">
                                <div class="fw-semibold text-dark mb-1" style="font-size:0.85rem;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $book->title }}</div>
                                <div style="font-size:0.75rem;color:#64748b">{{ $book->author }}</div>
                                <div class="mt-2 d-flex justify-content-between align-items-center">
                                    <span class="badge-status {{ $book->available_stock > 0 ? 'badge-available' : 'badge-inactive' }}">
                                        {{ $book->available_stock > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    @if($book->rating > 0)
                                    <span style="font-size:0.75rem;color:#f59e0b"><i class="bi bi-star-fill"></i> {{ number_format($book->rating,1) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Search Results -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0">
                {{ request('search') ? 'Hasil Pencarian: "'.request('search').'"' : (request('category_id') ? 'Buku Kategori' : 'Semua Buku') }}
                <span class="text-muted fw-normal" style="font-size:0.85rem">({{ $books->total() }} buku)</span>
            </h5>
        </div>

        @if($books->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
            <h5 class="text-muted">Buku tidak ditemukan</h5>
            <p class="text-muted">Coba kata kunci yang berbeda atau jelajahi kategori lain</p>
            <a href="{{ route('opac.index') }}" class="btn btn-primary">Lihat Semua Buku</a>
        </div>
        @else
        <div class="row g-3">
            @foreach($books as $book)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('opac.show', $book) }}" class="text-decoration-none">
                    <div class="book-card h-100">
                        @if($book->cover)
                            <img src="{{ asset('storage/'.$book->cover) }}" class="book-cover" alt="{{ $book->title }}">
                        @else
                            <div class="book-cover-placeholder"><i class="bi bi-book"></i></div>
                        @endif
                        <div class="p-3">
                            <div class="fw-semibold text-dark mb-1" style="font-size:0.875rem;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $book->title }}</div>
                            <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.5rem">{{ $book->author }}</div>
                            @if($book->category)
                            <span class="badge-status" style="background:{{ $book->category->color }}22;color:{{ $book->category->color }};font-size:0.68rem">{{ $book->category->name }}</span>
                            @endif
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span class="badge-status {{ $book->available_stock > 0 ? 'badge-available' : 'badge-inactive' }}" style="font-size:0.7rem">
                                    {{ $book->available_stock > 0 ? 'Tersedia ('.$book->available_stock.')' : 'Tidak Tersedia' }}
                                </span>
                                @if($book->rating > 0)
                                <span style="font-size:0.73rem;color:#f59e0b"><i class="bi bi-star-fill"></i> {{ number_format($book->rating,1) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $books->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</main>

<footer style="background:#071A30;color:#7AAAD4;text-align:center;padding:1.5rem;margin-top:3rem;font-size:0.82rem">
    &copy; {{ date('Y') }} {{ \App\Models\Setting::get('library_name') }} — {{ \App\Models\Setting::get('school_name') }}
    <span class="mx-2">|</span>
    <a href="{{ route('login') }}" style="color:#60AEED">Login Petugas</a>
</footer>

</body>
</html>
