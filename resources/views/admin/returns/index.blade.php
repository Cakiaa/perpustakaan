@extends('layouts.admin')
@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-arrow-left-circle me-2 text-success"></i>Pengembalian Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengembalian</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.returns.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Proses Pengembalian
    </a>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari no. pengembalian / anggota..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-arrow-left-circle text-success"></i>
            <h5>Riwayat Pengembalian</h5>
            <span class="badge bg-success ms-auto">{{ $returns->total() }} pengembalian</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr><th>No. Kembali</th><th>Anggota</th><th>Tgl Kembali</th><th>Keterlambatan</th><th>Denda</th><th>Status Denda</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($returns as $r)
                    <tr>
                        <td><a href="{{ route('admin.returns.show', $r) }}" class="fw-semibold text-success" style="font-size:0.82rem">{{ $r->return_number }}</a></td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $r->borrowing->member->name }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $r->borrowing->member->class }}</div>
                        </td>
                        <td style="font-size:0.82rem">{{ $r->return_date->format('d/m/Y') }}</td>
                        <td>
                            @if($r->late_days > 0)
                                <span class="text-danger fw-semibold" style="font-size:0.82rem">{{ $r->late_days }} hari</span>
                            @else
                                <span class="text-success" style="font-size:0.82rem"><i class="bi bi-check-circle"></i> Tepat</span>
                            @endif
                        </td>
                        <td class="{{ $r->fine_amount > 0 ? 'text-danger fw-semibold' : 'text-muted' }}" style="font-size:0.85rem">
                            {{ $r->fine_amount > 0 ? 'Rp'.number_format($r->fine_amount) : '—' }}
                        </td>
                        <td>
                            @if($r->fine_amount > 0)
                                @php $fc = match($r->fine_status){ 'paid'=>'badge-returned','waived'=>'badge-reserved','unpaid'=>'badge-overdue',default=>'badge-inactive' };
                                $fl = match($r->fine_status){ 'paid'=>'Lunas','waived'=>'Dibebaskan','unpaid'=>'Belum Bayar',default=>$r->fine_status }; @endphp
                                <span class="badge-status {{ $fc }}">{{ $fl }}</span>
                            @else
                                <span class="text-muted" style="font-size:0.8rem">—</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.returns.show', $r) }}" class="btn btn-icon btn-outline-info" data-bs-toggle="tooltip" title="Detail"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i><p class="text-muted">Belum ada pengembalian</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returns->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">Menampilkan {{ $returns->firstItem() }}–{{ $returns->lastItem() }} dari {{ $returns->total() }}</div>
            {{ $returns->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
