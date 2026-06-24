@extends('layouts.admin')
@section('title', 'Peminjaman Buku')
@section('page-title', 'Peminjaman Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-arrow-right-circle me-2 text-primary"></i>Peminjaman Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Peminjaman</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.borrowings.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Buat Peminjaman
    </a>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari no. pinjam / nama anggota..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="borrowed" {{ request('status')=='borrowed'?'selected':'' }}>Dipinjam</option>
                        <option value="returned" {{ request('status')=='returned'?'selected':'' }}>Dikembalikan</option>
                        <option value="overdue" {{ request('status')=='overdue'?'selected':'' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Dari tanggal">
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Hingga tanggal">
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-arrow-right-circle text-primary"></i>
            <h5>Daftar Peminjaman</h5>
            <span class="badge bg-primary ms-auto">{{ $borrowings->total() }} transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>No. Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Keterlambatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr class="{{ $b->isOverdue() ? 'table-danger' : '' }}" style="{{ $b->isOverdue() ? 'background:#fff5f5!important' : '' }}">
                        <td><a href="{{ route('admin.borrowings.show', $b) }}" class="fw-semibold text-primary" style="font-size:0.82rem">{{ $b->borrow_number }}</a></td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $b->member->name }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $b->member->class }}</div>
                        </td>
                        <td>
                            <div style="font-size:0.82rem">{{ $b->details->first()?->book?->title ?? '-' }}</div>
                            @if($b->details->count() > 1)
                                <div style="font-size:0.72rem;color:#94a3b8">+{{ $b->details->count()-1 }} buku lainnya</div>
                            @endif
                        </td>
                        <td style="font-size:0.82rem">{{ $b->borrow_date->format('d/m/Y') }}</td>
                        <td style="font-size:0.82rem">{{ $b->due_date->format('d/m/Y') }}</td>
                        <td>
                            @if($b->late_days > 0)
                                <span class="text-danger fw-semibold" style="font-size:0.82rem">{{ $b->late_days }} hari</span>
                            @else
                                <span class="text-muted" style="font-size:0.8rem">—</span>
                            @endif
                        </td>
                        <td>
                            @php $sc = match($b->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','overdue'=>'badge-overdue',default=>'badge-inactive' };
                            $sl = match($b->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','overdue'=>'Terlambat',default=>ucfirst($b->status) }; @endphp
                            <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.borrowings.show', $b) }}" class="btn btn-icon btn-outline-info" data-bs-toggle="tooltip" title="Detail"><i class="bi bi-eye"></i></a>
                                @if(in_array($b->status, ['borrowed','overdue']))
                                    <a href="{{ route('admin.returns.create', ['borrowing_id'=>$b->id]) }}" class="btn btn-icon btn-outline-success" data-bs-toggle="tooltip" title="Proses Pengembalian"><i class="bi bi-arrow-left-circle"></i></a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i><p class="text-muted">Tidak ada data peminjaman</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($borrowings->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">Menampilkan {{ $borrowings->firstItem() }}–{{ $borrowings->lastItem() }} dari {{ $borrowings->total() }}</div>
            {{ $borrowings->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
