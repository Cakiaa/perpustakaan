@extends('layouts.admin')
@section('title', 'Laporan Peminjaman')
@section('page-title', 'Laporan Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Laporan Peminjaman</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.borrowings', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Excel
        </a>
        <a href="{{ route('admin.reports.borrowings', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger">
            <i class="bi bi-file-pdf me-1"></i>PDF
        </a>
    </div>
</div>

<div class="px-3 pb-4">
    <!-- Filter -->
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Periode</label>
                    <select name="period" class="form-select" onchange="toggleCustomDate(this.value)">
                        @foreach(['daily'=>'Harian','weekly'=>'Mingguan','monthly'=>'Bulanan','yearly'=>'Tahunan','custom'=>'Kustom'] as $val=>$label)
                            <option value="{{ $val }}" {{ request('period',$val==='monthly'?'monthly':'')== $val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 custom-date" style="{{ request('period')==='custom'?'':'display:none' }}">
                    <label class="form-label">Dari</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2 custom-date" style="{{ request('period')==='custom'?'':'display:none' }}">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="borrowed" {{ request('status')=='borrowed'?'selected':'' }}>Dipinjam</option>
                        <option value="returned" {{ request('status')=='returned'?'selected':'' }}>Dikembalikan</option>
                        <option value="overdue" {{ request('status')=='overdue'?'selected':'' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="bi bi-arrow-right-circle"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $borrowings->count() }}</div><div class="stat-label">Total</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-check-circle"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $borrowings->where('status','returned')->count() }}</div><div class="stat-label">Dikembalikan</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="bi bi-clock"></i></div><div><div class="stat-value" style="font-size:1.5rem">{{ $borrowings->whereIn('status',['borrowed'])->count() }}</div><div class="stat-label">Sedang Dipinjam</div></div></div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="d-flex align-items-center gap-3"><div class="stat-icon" style="background:#fee2e2;color:#b91c1c"><i class="bi bi-exclamation-triangle"></i></div><div><div class="stat-value text-danger" style="font-size:1.5rem">{{ $borrowings->where('status','overdue')->count() }}</div><div class="stat-label">Terlambat</div></div></div></div></div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-table text-primary"></i>
            <h5>Data Peminjaman</h5>
            <span class="badge bg-primary ms-auto">{{ $borrowings->count() }} transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr><th>No. Pinjam</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td class="fw-semibold text-primary" style="font-size:0.8rem">{{ $b->borrow_number }}</td>
                        <td>
                            <div style="font-size:0.85rem;font-weight:500">{{ $b->member->name }}</div>
                            <div style="font-size:0.72rem;color:#64748b">{{ $b->member->class }}</div>
                        </td>
                        <td style="font-size:0.82rem">{{ $b->details->first()?->book?->title ?? '-' }}</td>
                        <td style="font-size:0.8rem">{{ $b->borrow_date->format('d/m/Y') }}</td>
                        <td style="font-size:0.8rem">{{ $b->due_date->format('d/m/Y') }}</td>
                        <td style="font-size:0.8rem">{{ $b->return_date?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            @php $sc = match($b->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','overdue'=>'badge-overdue',default=>'badge-inactive' };
                            $sl = match($b->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','overdue'=>'Terlambat',default=>ucfirst($b->status) }; @endphp
                            <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pada periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleCustomDate(val) {
    document.querySelectorAll('.custom-date').forEach(el => {
        el.style.display = val === 'custom' ? 'block' : 'none';
    });
}
</script>
@endpush
