@extends('layouts.admin')
@section('title', 'Manajemen Buku')
@section('page-title', 'Manajemen Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-journals me-2 text-primary"></i>Manajemen Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Buku</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Buku
    </a>
</div>

<div class="px-3 pb-4">
    <!-- Filter -->
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, ISBN..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                        <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                        <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-journals text-primary"></i>
            <h5>Daftar Buku</h5>
            <span class="badge bg-primary ms-auto">{{ $books->total() }} buku</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Cover</th>
                        <th>Kode / ISBN</th>
                        <th>Judul & Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $i => $book)
                    <tr>
                        <td>{{ $books->firstItem() + $i }}</td>
                        <td>
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->title }}" style="width:40px;height:52px;object-fit:cover;border-radius:4px">
                            @else
                                <div style="width:40px;height:52px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:4px;display:flex;align-items:center;justify-content:center;color:white;font-size:1rem">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.8rem;color:#6366f1">{{ $book->code }}</div>
                            <div style="font-size:0.75rem;color:#94a3b8">{{ $book->isbn ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.875rem">{{ Str::limit($book->title, 35) }}</div>
                            <div style="font-size:0.78rem;color:#64748b">{{ $book->author }}</div>
                        </td>
                        <td>
                            @if($book->category)
                                <span class="badge-status" style="background:{{ $book->category->color }}22;color:{{ $book->category->color }}">{{ $book->category->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-size:0.85rem"><span class="text-success fw-bold">{{ $book->available_stock }}</span>/{{ $book->stock }}</div>
                            <div style="font-size:0.72rem;color:#94a3b8">Tersedia/Total</div>
                        </td>
                        <td>
                            @php
                                $statusClass = match($book->status) {
                                    'available' => 'badge-available',
                                    'unavailable' => 'badge-inactive',
                                    'damaged' => 'badge-overdue',
                                    'lost' => 'badge-overdue',
                                    default => 'badge-inactive'
                                };
                                $statusLabel = match($book->status) {
                                    'available' => 'Tersedia',
                                    'unavailable' => 'Tdk Tersedia',
                                    'damaged' => 'Rusak',
                                    'lost' => 'Hilang',
                                    default => $book->status
                                };
                            @endphp
                            <span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.books.show', $book) }}" class="btn btn-icon btn-outline-info" data-bs-toggle="tooltip" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-icon btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirmDelete(this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-journals fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted">Belum ada buku. <a href="{{ route('admin.books.create') }}">Tambah buku pertama</a></p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($books->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">
                Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ $books->total() }} buku
            </div>
            {{ $books->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
