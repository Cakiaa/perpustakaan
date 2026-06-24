@extends('layouts.admin')
@section('title', 'Reservasi Buku')
@section('page-title', 'Reservasi Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-bookmark-check me-2 text-warning"></i>Reservasi Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Reservasi</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.reservations.create') }}" class="btn btn-warning text-white"><i class="bi bi-plus-lg me-1"></i>Buat Reservasi</a>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari reservasi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach(['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','cancelled'=>'Dibatalkan','borrowed'=>'Dipinjam'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-bookmark-check text-warning"></i>
            <h5>Daftar Reservasi</h5>
            <span class="badge bg-warning text-dark ms-auto">{{ $reservations->total() }} reservasi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr><th>No. Reservasi</th><th>Anggota</th><th>Buku</th><th>Tgl Reservasi</th><th>Kedaluwarsa</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($reservations as $rsv)
                    <tr>
                        <td class="fw-semibold text-warning" style="font-size:0.82rem">{{ $rsv->reservation_number }}</td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $rsv->member->name }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $rsv->member->class }}</div>
                        </td>
                        <td>
                            <div style="font-size:0.82rem;font-weight:500">{{ Str::limit($rsv->book->title, 30) }}</div>
                            <div style="font-size:0.72rem;color:#64748b">{{ $rsv->book->author }}</div>
                        </td>
                        <td style="font-size:0.82rem">{{ $rsv->reservation_date->format('d/m/Y') }}</td>
                        <td style="font-size:0.82rem" class="{{ $rsv->expired_date->isPast() && $rsv->status === 'pending' ? 'text-danger' : '' }}">{{ $rsv->expired_date->format('d/m/Y') }}</td>
                        <td>
                            @php $sc = match($rsv->status){ 'pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','cancelled'=>'badge-inactive','borrowed'=>'badge-borrowed',default=>'badge-inactive' };
                            $sl = match($rsv->status){ 'pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','cancelled'=>'Dibatalkan','borrowed'=>'Dipinjam',default=>$rsv->status }; @endphp
                            <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('admin.reservations.show', $rsv) }}" class="btn btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="Detail"><i class="bi bi-eye"></i></a>
                                @if($rsv->status === 'pending')
                                    <form method="POST" action="{{ route('admin.reservations.approve', $rsv) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-icon btn-outline-success" data-bs-toggle="tooltip" title="Setujui"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <button type="button" class="btn btn-icon btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $rsv->id }}" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                    <form method="POST" action="{{ route('admin.reservations.cancel', $rsv) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Batalkan"><i class="bi bi-slash-circle"></i></button>
                                    </form>
                                @endif
                                @if($rsv->rejection_reason)
                                    <button type="button" class="btn btn-icon btn-outline-info" data-bs-toggle="tooltip" title="{{ $rsv->rejection_reason }}"><i class="bi bi-info-circle"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if($rsv->status === 'pending')
                    <div class="modal fade" id="rejectModal{{ $rsv->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.reservations.reject', $rsv) }}">
                                    @csrf
                                    <div class="modal-header"><h5 class="modal-title">Tolak Reservasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                        <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Tolak Reservasi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr><td colspan="7" class="text-center py-5"><i class="bi bi-bookmark fs-1 text-muted d-block mb-2"></i><p class="text-muted">Tidak ada reservasi</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">Menampilkan {{ $reservations->firstItem() }}–{{ $reservations->lastItem() }} dari {{ $reservations->total() }}</div>
            {{ $reservations->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
