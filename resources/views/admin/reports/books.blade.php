@extends('layouts.admin')
@section('title', 'Laporan Buku')
@section('page-title', 'Laporan Koleksi Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-journals me-2 text-primary"></i>Laporan Koleksi Buku</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Laporan Buku</li></ol></nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.books', ['export'=>'excel']) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('admin.reports.books', ['export'=>'pdf']) }}" class="btn btn-danger"><i class="bi bi-file-pdf me-1"></i>PDF</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#ede9fe;color:#7c3aed"><i class="bi bi-journals"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $books->count() }}</div><div class="stat-label">Total Buku</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-check-circle"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $books->where('status','available')->count() }}</div><div class="stat-label">Tersedia</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="bi bi-exclamation-circle"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $books->where('status','damaged')->count() }}</div><div class="stat-label">Rusak</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fee2e2;color:#b91c1c"><i class="bi bi-x-circle"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $books->sum('total_borrowed') }}</div><div class="stat-label">Total Dipinjam</div></div></div></div></div>
    </div>

    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-trophy text-warning"></i><h5>Buku Berdasarkan Popularitas</h5></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Rank</th><th>Cover</th><th>Judul & Penulis</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Dipinjam</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($books as $i => $book)
                    <tr>
                        <td>
                            @if($i < 3)
                                <span style="font-size:1.2rem">{{ ['🥇','🥈','🥉'][$i] }}</span>
                            @else
                                <span class="text-muted fw-semibold">{{ $i+1 }}</span>
                            @endif
                        </td>
                        <td>
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" style="width:32px;height:42px;object-fit:cover;border-radius:3px">
                            @else
                                <div style="width:32px;height:42px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:3px;display:flex;align-items:center;justify-content:center;color:white;font-size:0.8rem"><i class="bi bi-book"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $book->title }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $book->author }}</div>
                        </td>
                        <td>
                            @if($book->category)
                                <span class="badge-status" style="background:{{ $book->category->color }}22;color:{{ $book->category->color }}">{{ $book->category->name }}</span>
                            @else - @endif
                        </td>
                        <td style="font-size:0.82rem">{{ $book->shelf?->code ?? '-' }}</td>
                        <td><span class="text-success fw-bold">{{ $book->available_stock }}</span>/{{ $book->stock }}</td>
                        <td class="fw-bold" style="color:#6366f1">{{ $book->total_borrowed }}x</td>
                        <td>
                            @php $sc = match($book->status){ 'available'=>'badge-available','unavailable'=>'badge-inactive','damaged'=>'badge-overdue',default=>'badge-inactive' };
                            $sl = match($book->status){ 'available'=>'Tersedia','unavailable'=>'Tdk Tersedia','damaged'=>'Rusak','lost'=>'Hilang',default=>$book->status }; @endphp
                            <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
