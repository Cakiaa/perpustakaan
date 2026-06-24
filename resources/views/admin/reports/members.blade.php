@extends('layouts.admin')
@section('title', 'Laporan Anggota')
@section('page-title', 'Laporan Anggota')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-people me-2 text-primary"></i>Laporan Anggota</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Laporan Anggota</li></ol></nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.members', ['export'=>'excel']) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('admin.reports.members', ['export'=>'pdf']) }}" class="btn btn-danger"><i class="bi bi-file-pdf me-1"></i>PDF</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="bi bi-people"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $members->count() }}</div><div class="stat-label">Total Anggota</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-person-check"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $members->where('status','active')->count() }}</div><div class="stat-label">Aktif</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="bi bi-person-x"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $members->where('status','inactive')->count() }}</div><div class="stat-label">Tidak Aktif</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fee2e2;color:#b91c1c"><i class="bi bi-cash-stack"></i></div><div><div class="stat-value" style="font-size:1.5rem">Rp{{ number_format($members->sum(fn($m) => $m->fines->sum('amount'))) }}</div><div class="stat-label">Total Denda</div></div></div></div></div>
    </div>

    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-person-lines-fill text-primary"></i><h5>Anggota Teraktif</h5></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Rank</th><th>Anggota</th><th>Kelas</th><th>Status</th><th>Total Pinjam</th><th>Denda Unpaid</th><th>Keanggotaan</th></tr></thead>
                <tbody>
                    @foreach($members->sortByDesc('total_borrowings') as $i => $member)
                    <tr>
                        <td class="fw-bold" style="color:#6366f1">{{ $i+1 }}</td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $member->name }}</div>
                            <div style="font-size:0.72rem;color:#64748b">{{ $member->member_number }}</div>
                        </td>
                        <td style="font-size:0.82rem">{{ $member->class ?? '-' }}</td>
                        <td>
                            @php $sc = match($member->status){ 'active'=>'badge-active','inactive'=>'badge-inactive','graduated'=>'badge-reserved',default=>'badge-inactive' }; @endphp
                            <span class="badge-status {{ $sc }}">{{ ucfirst($member->status) }}</span>
                        </td>
                        <td class="fw-bold text-primary" style="font-size:0.85rem">{{ $member->total_borrowings }}x</td>
                        <td class="{{ $member->fines->sum('amount') > 0 ? 'text-danger fw-semibold' : 'text-muted' }}" style="font-size:0.85rem">
                            {{ $member->fines->sum('amount') > 0 ? 'Rp'.number_format($member->fines->sum('amount')) : '—' }}
                        </td>
                        <td class="{{ $member->expired_at?->isPast() ? 'text-danger' : 'text-success' }}" style="font-size:0.82rem;font-weight:600">
                            {{ $member->expired_at?->format('d/m/Y') ?? '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
