@extends('layouts.admin')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-journal-text me-2 text-primary"></i>Log Aktivitas</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Log</li></ol></nav>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-4">
                    <div class="input-group"><span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari deskripsi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="action" class="form-select">
                        <option value="">Semua Aksi</option>
                        @foreach(['login','create','update','delete','action'] as $action)
                            <option value="{{ $action }}" {{ request('action')==$action?'selected':'' }}>{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
                <div class="col-6 col-md-2"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-list-check text-primary"></i><h5>Riwayat Aktivitas</h5><span class="badge bg-primary ms-auto">{{ $logs->total() }}</span></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td style="font-size:0.78rem;white-space:nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            @if($log->user)
                                <div class="fw-semibold" style="font-size:0.82rem">{{ $log->user->name }}</div>
                                <div style="font-size:0.72rem;color:#64748b">{{ $log->user->roles->first()?->name }}</div>
                            @else
                                <span class="text-muted" style="font-size:0.82rem">Sistem</span>
                            @endif
                        </td>
                        <td>
                            @php $ac = match($log->action){ 'create'=>'badge-approved','update'=>'badge-reserved','delete'=>'badge-overdue','login'=>'badge-borrowed',default=>'badge-inactive' }; @endphp
                            <span class="badge-status {{ $ac }}">{{ ucfirst($log->action) }}</span>
                        </td>
                        <td style="font-size:0.82rem;max-width:300px">{{ $log->description }}</td>
                        <td style="font-size:0.78rem;color:#64748b">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-journal fs-2 d-block mb-2"></i>Tidak ada log aktivitas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}</div>
            {{ $logs->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
