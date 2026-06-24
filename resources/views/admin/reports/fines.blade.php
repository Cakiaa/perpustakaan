@extends('layouts.admin')
@section('title', 'Laporan Denda')
@section('page-title', 'Laporan Denda')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-cash-stack me-2 text-danger"></i>Laporan Denda</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Laporan Denda</li></ol></nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.fines', array_merge(request()->all(),['export'=>'excel'])) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('admin.reports.fines', array_merge(request()->all(),['export'=>'pdf'])) }}" class="btn btn-danger"><i class="bi bi-file-pdf me-1"></i>PDF</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3"><label class="form-label">Periode</label>
                    <select name="period" class="form-select">
                        @foreach(['daily'=>'Harian','weekly'=>'Mingguan','monthly'=>'Bulanan','yearly'=>'Tahunan'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('period','monthly')==$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="unpaid" {{ request('status')=='unpaid'?'selected':'' }}>Belum Bayar</option>
                        <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Lunas</option>
                        <option value="waived" {{ request('status')=='waived'?'selected':'' }}>Dibebaskan</option>
                    </select>
                </div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fee2e2;color:#b91c1c"><i class="bi bi-exclamation-circle"></i></div><div><div class="stat-value text-danger" style="font-size:1.4rem">Rp{{ number_format($totalUnpaid) }}</div><div class="stat-label">Belum Bayar</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-check-circle"></i></div><div><div class="stat-value text-success" style="font-size:1.4rem">Rp{{ number_format($totalPaid) }}</div><div class="stat-label">Sudah Bayar</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="bi bi-shield-check"></i></div><div><div class="stat-value" style="font-size:1.4rem">{{ $fines->where('status','waived')->count() }}</div><div class="stat-label">Dibebaskan</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#f0f9ff;color:#0284c7"><i class="bi bi-cash-coin"></i></div><div><div class="stat-value" style="font-size:1.4rem">Rp{{ number_format($fines->sum('amount')) }}</div><div class="stat-label">Total Denda</div></div></div></div></div>
    </div>

    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-table text-danger"></i><h5>Data Denda</h5><span class="badge bg-danger ms-auto">{{ $fines->count() }} denda</span></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Tanggal</th><th>Anggota</th><th>Hari Terlambat</th><th>Tarif/Hari</th><th>Total Denda</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($fines as $fine)
                    <tr>
                        <td style="font-size:0.82rem">{{ $fine->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $fine->member->name }}</div>
                            <div style="font-size:0.72rem;color:#64748b">{{ $fine->member->class }}</div>
                        </td>
                        <td class="text-danger fw-semibold" style="font-size:0.85rem">{{ $fine->late_days }} hari</td>
                        <td style="font-size:0.82rem">Rp{{ number_format($fine->rate_per_day) }}</td>
                        <td class="fw-bold" style="font-size:0.9rem">Rp{{ number_format($fine->amount) }}</td>
                        <td>
                            @php $fc = match($fine->status){ 'paid'=>'badge-returned','waived'=>'badge-reserved','unpaid'=>'badge-overdue',default=>'badge-inactive' };
                            $fl = match($fine->status){ 'paid'=>'Lunas','waived'=>'Dibebaskan','unpaid'=>'Belum Bayar',default=>$fine->status }; @endphp
                            <span class="badge-status {{ $fc }}">{{ $fl }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data denda</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
