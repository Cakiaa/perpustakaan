@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
.chart-container { position: relative; height: 260px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Beranda</li>
            </ol>
        </nav>
    </div>
    <div class="text-muted" style="font-size:0.85rem">
        <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<div class="px-3 pb-4">

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background:#ede9fe;color:#7c3aed">
                        <i class="bi bi-journals"></i>
                    </div>
                    <span class="badge bg-light text-secondary" style="font-size:0.7rem">Total</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_books']) }}</div>
                <div class="stat-label mt-1">Total Buku</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8">
                        <i class="bi bi-people"></i>
                    </div>
                    <span class="badge bg-light text-secondary" style="font-size:0.7rem">Aktif</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
                <div class="stat-label mt-1">Anggota Aktif</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#15803d">
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    <span class="badge" style="background:#dcfce7;color:#15803d;font-size:0.7rem">Aktif: {{ $stats['active_borrowings'] }}</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total_borrowings']) }}</div>
                <div class="stat-label mt-1">Total Peminjaman</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background:#fef3c7;color:#b45309">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <span class="badge bg-danger" style="font-size:0.7rem">Terlambat</span>
                </div>
                <div class="stat-value text-danger">{{ number_format($stats['overdue']) }}</div>
                <div class="stat-label mt-1">Peminjaman Terlambat</div>
            </div>
        </div>
    </div>

    <!-- Second row stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#f0fdf4;color:#16a34a"><i class="bi bi-arrow-left-circle"></i></div>
                    <div>
                        <div class="stat-value" style="font-size:1.3rem">{{ number_format($stats['total_returns']) }}</div>
                        <div class="stat-label">Total Pengembalian</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef2f2;color:#dc2626"><i class="bi bi-cash"></i></div>
                    <div>
                        <div class="stat-value" style="font-size:1.3rem">Rp{{ number_format($stats['unpaid_fines']) }}</div>
                        <div class="stat-label">Denda Belum Bayar</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fffbeb;color:#d97706"><i class="bi bi-bookmark-check"></i></div>
                    <div>
                        <div class="stat-value" style="font-size:1.3rem">{{ number_format($stats['pending_reservations']) }}</div>
                        <div class="stat-label">Reservasi Pending</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#f0f9ff;color:#0284c7"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <div class="stat-value" style="font-size:1.3rem">{{ $stats['active_borrowings'] }}</div>
                        <div class="stat-label">Sedang Dipinjam</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- Chart -->
        <div class="col-12 col-xl-8">
            <div class="content-card h-100">
                <div class="card-header-custom">
                    <i class="bi bi-bar-chart-line text-primary"></i>
                    <h5>Statistik Peminjaman 12 Bulan Terakhir</h5>
                </div>
                <div class="card-body-custom">
                    <div class="chart-container">
                        <canvas id="borrowingChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular Books -->
        <div class="col-12 col-xl-4">
            <div class="content-card h-100">
                <div class="card-header-custom">
                    <i class="bi bi-trophy text-warning"></i>
                    <h5>Buku Terpopuler</h5>
                </div>
                <div class="card-body-custom p-0">
                    @forelse($popularBooks as $i => $book)
                    <div class="d-flex align-items-center gap-3 px-4 py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span class="fw-bold" style="font-size:1.1rem;color:#94a3b8;min-width:24px">{{ $i+1 }}</span>
                        <div style="flex:1;min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:0.85rem">{{ $book->title }}</div>
                            <div style="font-size:0.75rem;color:#64748b">{{ $book->author }}</div>
                        </div>
                        <span class="badge-status badge-borrowed">{{ $book->borrow_count }}x</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted"><i class="bi bi-inbox fs-4 d-block mb-2"></i>Belum ada data</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Active Borrowings -->
        <div class="col-12 col-xl-7">
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-arrow-right-circle text-success"></i>
                    <h5>Peminjaman Aktif Terbaru</h5>
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-sm btn-outline-primary ms-auto">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>No. Pinjam</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeBorrowings as $b)
                            <tr>
                                <td><a href="{{ route('admin.borrowings.show', $b) }}" class="text-primary fw-semibold" style="font-size:0.8rem">{{ $b->borrow_number }}</a></td>
                                <td>
                                    <div style="font-size:0.85rem;font-weight:500">{{ $b->member->name }}</div>
                                    <div style="font-size:0.72rem;color:#64748b">{{ $b->member->class }}</div>
                                </td>
                                <td style="font-size:0.82rem">{{ $b->details->first()?->book?->title ?? '-' }}</td>
                                <td>
                                    <span style="font-size:0.8rem">{{ $b->due_date->format('d/m/Y') }}</span>
                                    @if($b->isOverdue())
                                        <br><small class="text-danger">Terlambat {{ $b->late_days }} hari</small>
                                    @endif
                                </td>
                                <td>
                                    @if($b->isOverdue())
                                        <span class="badge-status badge-overdue">Terlambat</span>
                                    @else
                                        <span class="badge-status badge-borrowed">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada peminjaman aktif</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Overdue Notifications -->
        <div class="col-12 col-xl-5">
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-bell-fill text-danger"></i>
                    <h5>Notifikasi Keterlambatan</h5>
                </div>
                <div class="card-body-custom p-0">
                    @forelse($overdueList as $b)
                    <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom" style="border-color:#f1f5f9!important">
                        <div class="avatar-placeholder flex-shrink-0" style="background:linear-gradient(135deg,#ef4444,#dc2626)">
                            {{ strtoupper(substr($b->member->name, 0, 2)) }}
                        </div>
                        <div style="flex:1;min-width:0">
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $b->member->name }}</div>
                            <div class="text-truncate" style="font-size:0.78rem;color:#64748b">{{ $b->details->first()?->book?->title ?? '-' }}</div>
                            <div class="text-danger" style="font-size:0.75rem;font-weight:600">
                                <i class="bi bi-clock me-1"></i>Terlambat {{ $b->late_days }} hari
                            </div>
                        </div>
                        <a href="{{ route('admin.returns.create', ['borrowing_id' => $b->id]) }}" class="btn btn-sm btn-outline-danger flex-shrink-0" style="font-size:0.75rem">
                            Proses
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-2"></i>
                        Tidak ada keterlambatan
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('borrowingChart');
const isDark = document.body.classList.contains('dark-mode');
const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
const textColor = isDark ? '#94a3b8' : '#64748b';

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartData['labels']),
        datasets: [
            {
                label: 'Peminjaman',
                data: @json($chartData['borrowings']),
                backgroundColor: 'rgba(99,102,241,0.7)',
                borderColor: '#6366f1',
                borderWidth: 1,
                borderRadius: 4,
            },
            {
                label: 'Pengembalian',
                data: @json($chartData['returns']),
                backgroundColor: 'rgba(16,185,129,0.7)',
                borderColor: '#10b981',
                borderWidth: 1,
                borderRadius: 4,
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: textColor, font: { size: 12 } } },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 11 } } },
            y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor, font: { size: 11 } } }
        }
    }
});
</script>
@endpush
