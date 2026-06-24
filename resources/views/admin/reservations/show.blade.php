@extends('layouts.admin')
@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-bookmark-check me-2 text-warning"></i>Detail Reservasi</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.reservations.index') }}">Reservasi</a></li>
                <li class="breadcrumb-item active">{{ $reservation->reservation_number }}</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="px-3 pb-4">
    <div class="row g-3">

        <!-- Info Reservasi -->
        <div class="col-12 col-lg-8">
            <div class="content-card mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle text-warning"></i>
                    <h5>Informasi Reservasi</h5>
                    @php
                        $sc = match($reservation->status) {
                            'pending'   => 'badge-pending',
                            'approved'  => 'badge-approved',
                            'rejected'  => 'badge-rejected',
                            'cancelled' => 'badge-inactive',
                            'converted' => 'badge-borrowed',
                            default     => 'badge-inactive',
                        };
                        $sl = match($reservation->status) {
                            'pending'   => 'Menunggu',
                            'approved'  => 'Disetujui',
                            'rejected'  => 'Ditolak',
                            'cancelled' => 'Dibatalkan',
                            'converted' => 'Dipinjam',
                            default     => ucfirst($reservation->status),
                        };
                    @endphp
                    <span class="badge-status {{ $sc }} ms-auto">{{ $sl }}</span>
                </div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">No. Reservasi</div>
                            <div class="fw-bold text-primary" style="font-size:1rem">{{ $reservation->reservation_number }}</div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Tgl Reservasi</div>
                            <div style="font-size:0.9rem">{{ $reservation->reservation_date?->format('d MMMM Y') ?? $reservation->reservation_date }}</div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Tgl Kadaluarsa</div>
                            <div class="{{ $reservation->expired_date?->isPast() && $reservation->status === 'pending' ? 'text-danger fw-bold' : '' }}" style="font-size:0.9rem">
                                {{ $reservation->expired_date?->format('d/m/Y') ?? '-' }}
                                @if($reservation->expired_date?->isPast() && $reservation->status === 'pending')
                                    <span class="badge-status badge-overdue ms-1">Kadaluarsa</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Diproses Oleh</div>
                            <div style="font-size:0.9rem">{{ $reservation->user?->name ?? '-' }}</div>
                        </div>
                        @if($reservation->notes)
                        <div class="col-12">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Catatan</div>
                            <div style="font-size:0.9rem;color:#374151">{{ $reservation->notes }}</div>
                        </div>
                        @endif
                        @if($reservation->rejection_reason)
                        <div class="col-12">
                            <div style="font-size:0.72rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Alasan Penolakan</div>
                            <div class="text-danger" style="font-size:0.9rem">{{ $reservation->rejection_reason }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Buku yang Dipesan -->
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-journals text-primary"></i>
                    <h5>Buku yang Dipesan</h5>
                </div>
                <div class="card-body-custom">
                    <div class="d-flex gap-3 align-items-start">
                        @if($reservation->book->cover)
                            <img src="{{ asset('storage/'.$reservation->book->cover) }}" alt="{{ $reservation->book->title }}"
                                 style="width:70px;height:90px;object-fit:cover;border-radius:6px;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,0.15)">
                        @else
                            <div style="width:70px;height:90px;background:linear-gradient(135deg,#1B4F8A,#0D2D5E);border-radius:6px;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem">
                                <i class="bi bi-book"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold" style="font-size:1rem;color:#0f172a">{{ $reservation->book->title }}</div>
                            <div style="font-size:0.875rem;color:#64748b;margin-bottom:0.5rem">oleh {{ $reservation->book->author }}</div>
                            @if($reservation->book->category)
                                <span class="badge-status" style="background:{{ $reservation->book->category->color }}22;color:{{ $reservation->book->category->color }}">
                                    {{ $reservation->book->category->name }}
                                </span>
                            @endif
                            <div class="mt-2" style="font-size:0.8rem;color:#64748b">
                                Kode: <strong>{{ $reservation->book->code }}</strong>
                                <span class="ms-3">Stok tersedia: <strong class="{{ $reservation->book->available_stock > 0 ? 'text-success' : 'text-danger' }}">{{ $reservation->book->available_stock }}</strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Aksi -->
        <div class="col-12 col-lg-4">
            <!-- Info Anggota -->
            <div class="content-card mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-person text-primary"></i>
                    <h5>Anggota</h5>
                </div>
                <div class="card-body-custom text-center">
                    <div class="avatar-placeholder mx-auto mb-2" style="width:56px;height:56px;font-size:1rem">
                        {{ strtoupper(substr($reservation->member->name, 0, 2)) }}
                    </div>
                    <div class="fw-bold" style="font-size:0.95rem">{{ $reservation->member->name }}</div>
                    <div style="font-size:0.8rem;color:#64748b">{{ $reservation->member->member_number }}</div>
                    @if($reservation->member->class)
                        <div style="font-size:0.8rem;color:#64748b">{{ $reservation->member->class }}</div>
                    @endif
                    <div class="mt-2">
                        @php $ms = match($reservation->member->status){ 'active'=>'badge-active','inactive'=>'badge-inactive','graduated'=>'badge-reserved',default=>'badge-inactive' }; @endphp
                        <span class="badge-status {{ $ms }}">{{ ucfirst($reservation->member->status) }}</span>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            @if($reservation->status === 'pending')
            <div class="content-card">
                <div class="card-header-custom">
                    <i class="bi bi-gear text-primary"></i>
                    <h5>Aksi</h5>
                </div>
                <div class="card-body-custom d-grid gap-2">
                    <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Setujui Reservasi
                        </button>
                    </form>

                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#modalReject">
                        <i class="bi bi-x-circle me-1"></i>Tolak Reservasi
                    </button>

                    <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100"
                            onclick="return confirm('Batalkan reservasi ini?')">
                            <i class="bi bi-slash-circle me-1"></i>Batalkan
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="modalReject" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.reservations.reject', $reservation) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-x-circle text-danger me-2"></i>Tolak Reservasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="rejection_reason" class="form-control" rows="3" required
                        placeholder="Tuliskan alasan penolakan..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Reservasi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
