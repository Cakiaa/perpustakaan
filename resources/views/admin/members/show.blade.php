@extends('layouts.admin')
@section('title', $member->name)
@section('page-title', 'Detail Anggota')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-person-circle me-2 text-info"></i>Detail Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Anggota</a></li>
                <li class="breadcrumb-item active">{{ $member->name }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.members.card', $member) }}" class="btn btn-success" target="_blank"><i class="bi bi-credit-card me-1"></i>Cetak Kartu</a>
        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-warning text-white"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3">
        <!-- Profile Card -->
        <div class="col-12 col-lg-4">
            <div class="content-card mb-3">
                <div class="card-body-custom text-center py-4">
                    @if($member->photo)
                        <img src="{{ asset('storage/'.$member->photo) }}" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:4px solid #6366f1;margin-bottom:1rem">
                    @else
                        <div class="avatar-placeholder mx-auto mb-3" style="width:80px;height:80px;font-size:1.75rem">
                            {{ strtoupper(substr($member->name,0,2)) }}
                        </div>
                    @endif
                    <h5 class="fw-bold mb-1">{{ $member->name }}</h5>
                    <div style="font-size:0.85rem;color:#64748b">{{ $member->class }} — {{ $member->major }}</div>
                    <div class="mt-2">
                        @php $sc = match($member->status){ 'active'=>'badge-active','inactive'=>'badge-inactive','graduated'=>'badge-reserved',default=>'badge-inactive' }; @endphp
                        <span class="badge-status {{ $sc }}">{{ ucfirst($member->status) }}</span>
                    </div>
                    <hr>
                    <div class="text-start">
                        <div class="mb-2">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">No. Anggota</div>
                            <div class="fw-bold" style="color:#6366f1">{{ $member->member_number }}</div>
                        </div>
                        @if($member->nis)
                        <div class="mb-2">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">NIS</div>
                            <div style="font-size:0.9rem">{{ $member->nis }}</div>
                        </div>
                        @endif
                        @if($member->phone)
                        <div class="mb-2">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Telepon</div>
                            <div style="font-size:0.9rem">{{ $member->phone }}</div>
                        </div>
                        @endif
                        @if($member->email)
                        <div class="mb-2">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Email</div>
                            <div style="font-size:0.85rem">{{ $member->email }}</div>
                        </div>
                        @endif
                        <div class="mb-2">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Terdaftar</div>
                            <div style="font-size:0.9rem">{{ $member->registered_at?->format('d F Y') }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Aktif Hingga</div>
                            <div class="fw-semibold {{ $member->expired_at?->isPast() ? 'text-danger' : 'text-success' }}" style="font-size:0.9rem">
                                {{ $member->expired_at?->format('d F Y') ?? '-' }}
                            </div>
                        </div>
                    </div>
                    @if($member->qr_code)
                    <hr>
                    <div class="text-center">
                        <div style="font-size:0.75rem;color:#94a3b8;margin-bottom:0.5rem">QR Code Anggota</div>
                        <img src="{{ asset('storage/'.$member->qr_code) }}" style="width:100px;height:100px">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Stats -->
            <div class="content-card">
                <div class="card-header-custom"><i class="bi bi-bar-chart text-primary"></i><h5>Statistik</h5></div>
                <div class="card-body-custom">
                    @php
                        $totalBorrow = $member->borrowings->count();
                        $activeBorrow = $member->borrowings->whereIn('status',['borrowed','overdue'])->count();
                        $unpaidFines = $member->fines->where('status','unpaid')->sum('amount');
                    @endphp
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.85rem;color:#64748b">Total Peminjaman</span>
                        <span class="fw-semibold">{{ $totalBorrow }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.85rem;color:#64748b">Sedang Dipinjam</span>
                        <span class="fw-semibold text-primary">{{ $activeBorrow }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span style="font-size:0.85rem;color:#64748b">Denda Belum Bayar</span>
                        <span class="fw-semibold {{ $unpaidFines > 0 ? 'text-danger' : 'text-success' }}">Rp{{ number_format($unpaidFines) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrowing History -->
        <div class="col-12 col-lg-8">
            <div class="content-card mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-clock-history text-primary"></i>
                    <h5>Riwayat Peminjaman</h5>
                    <a href="{{ route('admin.borrowings.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-primary ms-auto"><i class="bi bi-plus me-1"></i>Pinjam Buku</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr><th>No. Pinjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($member->borrowings->sortByDesc('borrow_date')->take(10) as $b)
                            <tr>
                                <td><a href="{{ route('admin.borrowings.show', $b) }}" class="text-primary fw-semibold" style="font-size:0.8rem">{{ $b->borrow_number }}</a></td>
                                <td style="font-size:0.82rem">{{ $b->details->first()?->book?->title ?? '-' }}</td>
                                <td style="font-size:0.8rem">{{ $b->borrow_date?->format('d/m/Y') }}</td>
                                <td style="font-size:0.8rem">{{ $b->due_date?->format('d/m/Y') }}</td>
                                <td>
                                    @php $sc = match($b->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','overdue'=>'badge-overdue',default=>'badge-inactive' };
                                    $sl = match($b->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','overdue'=>'Terlambat',default=>$b->status }; @endphp
                                    <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat peminjaman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Fine History -->
            @if($member->fines->count() > 0)
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-cash text-danger"></i>
                    <h5>Riwayat Denda</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr><th>Tanggal</th><th>Jumlah Hari</th><th>Denda</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($member->fines->sortByDesc('created_at') as $fine)
                            <tr>
                                <td style="font-size:0.82rem">{{ $fine->created_at->format('d/m/Y') }}</td>
                                <td style="font-size:0.82rem">{{ $fine->late_days }} hari</td>
                                <td style="font-size:0.85rem;font-weight:600">Rp{{ number_format($fine->amount) }}</td>
                                <td>
                                    @php $fc = match($fine->status){ 'paid'=>'badge-returned','waived'=>'badge-reserved','unpaid'=>'badge-overdue',default=>'badge-inactive' };
                                    $fl = match($fine->status){ 'paid'=>'Lunas','waived'=>'Dibebaskan','unpaid'=>'Belum Bayar',default=>$fine->status }; @endphp
                                    <span class="badge-status {{ $fc }}">{{ $fl }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
