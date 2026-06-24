@extends('layouts.admin')
@section('title', $book->title)
@section('page-title', 'Detail Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-book me-2 text-info"></i>Detail Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($book->title, 30) }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <div class="content-card mb-3">
                <div class="card-body-custom text-center">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->title }}" style="max-width:100%;max-height:280px;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.15)">
                    @else
                        <div style="height:200px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-size:4rem">
                            <i class="bi bi-book"></i>
                        </div>
                    @endif
                    <div class="mt-3">
                        <span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:0.85rem;padding:0.4rem 0.8rem">{{ $book->code }}</span>
                    </div>
                </div>
            </div>

            @if($book->qr_code)
            <div class="content-card mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-qr-code text-primary"></i>
                    <h5>QR Code Buku</h5>
                </div>
                <div class="card-body-custom text-center">
                    <img src="{{ asset('storage/'.$book->qr_code) }}" alt="QR Code {{ $book->code }}" style="width:150px;height:150px">
                    <div class="mt-2" style="font-size:0.78rem;color:#64748b">{{ $book->code }}</div>
                    <a href="{{ asset('storage/'.$book->qr_code) }}" download="{{ $book->code }}.svg" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="bi bi-download me-1"></i>Unduh QR
                    </a>
                </div>
            </div>
            @endif

            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-bar-chart text-primary"></i>
                    <h5>Statistik</h5>
                </div>
                <div class="card-body-custom">
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.85rem;color:#64748b">Total Stok</span>
                        <span class="fw-semibold">{{ $book->stock }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.85rem;color:#64748b">Tersedia</span>
                        <span class="fw-semibold text-success">{{ $book->available_stock }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.85rem;color:#64748b">Dipinjam</span>
                        <span class="fw-semibold text-primary">{{ $book->stock - $book->available_stock }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span style="font-size:0.85rem;color:#64748b">Total Dipinjam</span>
                        <span class="fw-semibold">{{ $book->borrowingDetails->count() }}x</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="content-card mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle text-primary"></i>
                    <h5>Informasi Buku</h5>
                </div>
                <div class="card-body-custom">
                    <h4 class="fw-bold mb-1">{{ $book->title }}</h4>
                    <p class="text-muted mb-3">oleh <strong>{{ $book->author }}</strong></p>

                    <div class="row g-3">
                        @if($book->isbn)
                        <div class="col-md-6">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">ISBN</div>
                            <div style="font-size:0.9rem">{{ $book->isbn }}</div>
                        </div>
                        @endif
                        @if($book->publisher)
                        <div class="col-md-6">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Penerbit</div>
                            <div style="font-size:0.9rem">{{ $book->publisher }}</div>
                        </div>
                        @endif
                        @if($book->publish_year)
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Tahun Terbit</div>
                            <div style="font-size:0.9rem">{{ $book->publish_year }}</div>
                        </div>
                        @endif
                        @if($book->pages)
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Jumlah Halaman</div>
                            <div style="font-size:0.9rem">{{ number_format($book->pages) }} halaman</div>
                        </div>
                        @endif
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Bahasa</div>
                            <div style="font-size:0.9rem">{{ $book->language }}</div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Kategori</div>
                            <div>
                                @if($book->category)
                                    <span class="badge-status" style="background:{{ $book->category->color }}22;color:{{ $book->category->color }}">{{ $book->category->name }}</span>
                                @else -
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase">Rak</div>
                            <div style="font-size:0.9rem">{{ $book->shelf ? $book->shelf->code . ' - ' . $book->shelf->name : '-' }}</div>
                        </div>
                    </div>

                    @if($book->description)
                    <hr>
                    <div style="font-size:0.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:0.5rem">Deskripsi</div>
                    <p style="font-size:0.9rem;color:#374151">{{ $book->description }}</p>
                    @endif
                </div>
            </div>

            <!-- Borrow History -->
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-clock-history text-primary"></i>
                    <h5>Riwayat Peminjaman</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Anggota</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($book->borrowingDetails->take(10) as $detail)
                            <tr>
                                <td style="font-size:0.85rem">{{ $detail->borrowing->member->name ?? '-' }}</td>
                                <td style="font-size:0.85rem">{{ $detail->borrowing->borrow_date?->format('d/m/Y') }}</td>
                                <td style="font-size:0.85rem">{{ $detail->borrowing->due_date?->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $sc = match($detail->status) { 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','lost'=>'badge-overdue',default=>'badge-inactive' };
                                        $sl = match($detail->status) { 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','lost'=>'Hilang',default=>$detail->status };
                                    @endphp
                                    <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum pernah dipinjam</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
