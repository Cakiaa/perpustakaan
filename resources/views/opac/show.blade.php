<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} — {{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#f1f5f9">

<nav style="background:#0D2D5E;padding:0.75rem 1.5rem;border-bottom:3px solid #F0921A" class="d-flex align-items-center gap-3">
    <a href="{{ route('opac.index') }}" style="color:#60AEED;text-decoration:none;display:flex;align-items:center;gap:0.5rem">
        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
    </a>
    <span style="color:#475569">|</span>
    <span style="color:#94a3b8;font-size:0.85rem">{{ \App\Models\Setting::get('library_name') }}</span>
</nav>

<main class="container py-4">
    <div class="row g-4">
        <!-- Book Cover -->
        <div class="col-12 col-md-4 col-lg-3">
            <div style="background:#fff;border-radius:12px;padding:1.5rem;text-align:center;border:1px solid #e2e8f0;position:sticky;top:1rem">
                @if($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->title }}" style="max-width:100%;max-height:300px;border-radius:8px;box-shadow:0 8px 30px rgba(0,0,0,0.15)">
                @else
                    <div style="height:250px;background:linear-gradient(135deg,#1B4F8A,#0D2D5E);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-size:4rem">
                        <i class="bi bi-book"></i>
                    </div>
                @endif

                <div class="mt-3">
                    @if($book->available_stock > 0)
                        <div style="background:#dcfce7;color:#15803d;border-radius:8px;padding:0.75rem;font-weight:700;font-size:0.9rem">
                            <i class="bi bi-check-circle-fill me-1"></i>Tersedia ({{ $book->available_stock }} eksemplar)
                        </div>
                    @else
                        <div style="background:#fee2e2;color:#b91c1c;border-radius:8px;padding:0.75rem;font-weight:700;font-size:0.9rem">
                            <i class="bi bi-x-circle-fill me-1"></i>Sedang Dipinjam
                        </div>
                    @endif
                </div>
                <div class="mt-2" style="font-size:0.78rem;color:#64748b">Kode: <strong>{{ $book->code }}</strong></div>
                @if($book->shelf)
                <div style="font-size:0.78rem;color:#64748b">Rak: <strong>{{ $book->shelf->code }}</strong></div>
                @endif
            </div>
        </div>

        <!-- Book Details -->
        <div class="col-12 col-md-8 col-lg-9">
            <div style="background:#fff;border-radius:12px;padding:2rem;border:1px solid #e2e8f0">
                @if($book->category)
                <span class="badge-status mb-3 d-inline-block" style="background:{{ $book->category->color }}22;color:{{ $book->category->color }}">{{ $book->category->name }}</span>
                @endif

                <h1 style="font-size:1.75rem;font-weight:800;color:#0f172a;margin-bottom:0.5rem">{{ $book->title }}</h1>
                <p style="font-size:1rem;color:#64748b;margin-bottom:1.5rem">oleh <strong style="color:#374151">{{ $book->author }}</strong></p>

                @if($book->rating > 0)
                <div class="d-flex align-items-center gap-2 mb-3">
                    @for($i=1;$i<=5;$i++)
                        <i class="bi bi-star{{ $i <= round($book->rating) ? '-fill' : '' }}" style="color:#f59e0b;font-size:1.1rem"></i>
                    @endfor
                    <span style="font-size:0.875rem;color:#64748b">{{ number_format($book->rating,1) }} ({{ $book->rating_count }} ulasan)</span>
                </div>
                @endif

                <!-- Info Grid -->
                <div class="row g-3 mb-4 p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
                    @if($book->isbn)
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">ISBN</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ $book->isbn }}</div>
                    </div>
                    @endif
                    @if($book->publisher)
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Penerbit</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ $book->publisher }}</div>
                    </div>
                    @endif
                    @if($book->publish_year)
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Tahun</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ $book->publish_year }}</div>
                    </div>
                    @endif
                    @if($book->pages)
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Halaman</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ number_format($book->pages) }}</div>
                    </div>
                    @endif
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Bahasa</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ $book->language }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Stok Total</div>
                        <div style="font-size:0.9rem;font-weight:500">{{ $book->stock }} eksemplar</div>
                    </div>
                </div>

                @if($book->description)
                <h5 class="fw-bold mb-2">Sinopsis</h5>
                <p style="font-size:0.95rem;color:#374151;line-height:1.7">{{ $book->description }}</p>
                @endif

                <hr>
                <div class="d-flex align-items-center gap-2 mt-3">
                    <i class="bi bi-info-circle text-primary"></i>
                    <span style="font-size:0.85rem;color:#64748b">Untuk meminjam buku ini, kunjungi perpustakaan dan tunjukkan kartu anggotamu kepada petugas.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books -->
    @if($related->count() > 0)
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Buku Lain dalam Kategori yang Sama</h5>
        <div class="row g-3">
            @foreach($related as $rel)
            <div class="col-6 col-md-3">
                <a href="{{ route('opac.show', $rel) }}" class="text-decoration-none">
                    <div class="book-card">
                        @if($rel->cover)
                            <img src="{{ asset('storage/'.$rel->cover) }}" class="book-cover" alt="{{ $rel->title }}">
                        @else
                            <div class="book-cover-placeholder"><i class="bi bi-book"></i></div>
                        @endif
                        <div class="p-3">
                            <div class="fw-semibold text-dark" style="font-size:0.85rem;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $rel->title }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $rel->author }}</div>
                            <span class="badge-status mt-2 d-inline-block {{ $rel->available_stock>0?'badge-available':'badge-inactive' }}" style="font-size:0.68rem">
                                {{ $rel->available_stock>0?'Tersedia':'Habis' }}
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</main>

<footer style="background:#071A30;color:#7AAAD4;text-align:center;padding:1.5rem;margin-top:3rem;font-size:0.82rem">
    &copy; {{ date('Y') }} {{ \App\Models\Setting::get('library_name') }} — {{ \App\Models\Setting::get('school_name') }}
</footer>

</body>
</html>
