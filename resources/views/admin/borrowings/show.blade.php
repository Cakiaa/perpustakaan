@extends('layouts.admin')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-file-earmark-text me-2 text-info"></i>Detail Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.borrowings.index') }}">Peminjaman</a></li>
                <li class="breadcrumb-item active">{{ $borrowing->borrow_number }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        @if(in_array($borrowing->status, ['borrowed','overdue']))
            <a href="{{ route('admin.returns.create', ['borrowing_id'=>$borrowing->id]) }}" class="btn btn-success">
                <i class="bi bi-arrow-left-circle me-1"></i>Proses Pengembalian
            </a>
        @endif
        <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <div class="content-card mb-3">
                <div class="card-header-custom"><i class="bi bi-info-circle text-primary"></i><h5>Info Peminjaman</h5></div>
                <div class="card-body-custom">
                    <div class="mb-3 text-center">
                        @php $sc = match($borrowing->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','overdue'=>'badge-overdue',default=>'badge-inactive' };
                        $sl = match($borrowing->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','overdue'=>'Terlambat',default=>ucfirst($borrowing->status) }; @endphp
                        <span class="badge-status {{ $sc }}" style="font-size:0.9rem;padding:0.5rem 1rem">{{ $sl }}</span>
                    </div>
                    @foreach([
                        ['No. Peminjaman', $borrowing->borrow_number],
                        ['Tanggal Pinjam', $borrowing->borrow_date->format('d F Y')],
                        ['Jatuh Tempo', $borrowing->due_date->format('d F Y')],
                        ['Tanggal Kembali', $borrowing->return_date?->format('d F Y') ?? '-'],
                        ['Petugas', $borrowing->user->name ?? '-'],
                    ] as [$label, $val])
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.82rem;color:#64748b">{{ $label }}</span>
                        <span class="fw-semibold" style="font-size:0.82rem">{{ $val }}</span>
                    </div>
                    @endforeach
                    @if($borrowing->late_days > 0)
                    <div class="d-flex justify-content-between py-2">
                        <span style="font-size:0.82rem;color:#ef4444">Keterlambatan</span>
                        <span class="fw-bold text-danger" style="font-size:0.82rem">{{ $borrowing->late_days }} hari</span>
                    </div>
                    @endif
                    @if($borrowing->notes)
                    <div class="mt-3 p-2 rounded" style="background:#f8fafc;font-size:0.82rem;color:#64748b">
                        <i class="bi bi-chat-left-text me-1"></i>{{ $borrowing->notes }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="content-card">
                <div class="card-header-custom"><i class="bi bi-person text-primary"></i><h5>Data Anggota</h5></div>
                <div class="card-body-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-placeholder" style="width:48px;height:48px;font-size:1rem">
                            {{ strtoupper(substr($borrowing->member->name,0,2)) }}
                        </div>
                        <div>
                            <div class="fw-bold">{{ $borrowing->member->name }}</div>
                            <div style="font-size:0.8rem;color:#64748b">{{ $borrowing->member->class }}</div>
                            <div style="font-size:0.78rem;color:#6366f1;font-weight:600">{{ $borrowing->member->member_number }}</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.members.show', $borrowing->member) }}" class="btn btn-sm btn-outline-primary w-100">Lihat Profil Anggota</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="content-card mb-3">
                <div class="card-header-custom"><i class="bi bi-journals text-primary"></i><h5>Buku Dipinjam</h5></div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Cover</th><th>Buku</th><th>Kode</th><th>Kondisi Awal</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($borrowing->details as $detail)
                            <tr>
                                <td>
                                    @if($detail->book->cover)
                                        <img src="{{ asset('storage/'.$detail->book->cover) }}" style="width:35px;height:46px;object-fit:cover;border-radius:3px">
                                    @else
                                        <div style="width:35px;height:46px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:3px;display:flex;align-items:center;justify-content:center;color:white"><i class="bi bi-book" style="font-size:0.9rem"></i></div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold" style="font-size:0.85rem">{{ $detail->book->title }}</div>
                                    <div style="font-size:0.75rem;color:#64748b">{{ $detail->book->author }}</div>
                                </td>
                                <td style="font-size:0.82rem;color:#6366f1">{{ $detail->book->code }}</td>
                                <td style="font-size:0.82rem">{{ $detail->condition_before ?? 'Baik' }}</td>
                                <td>
                                    @php $dc = match($detail->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','lost'=>'badge-overdue',default=>'badge-inactive' };
                                    $dl = match($detail->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','lost'=>'Hilang',default=>$detail->status }; @endphp
                                    <span class="badge-status {{ $dc }}">{{ $dl }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($borrowing->return)
            <div class="content-card">
                <div class="card-header-custom"><i class="bi bi-arrow-left-circle text-success"></i><h5>Data Pengembalian</h5></div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">No. Pengembalian</div>
                            <div class="fw-bold text-success">{{ $borrowing->return->return_number }}</div>
                        </div>
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Tanggal Kembali</div>
                            <div style="font-size:0.9rem">{{ $borrowing->return->return_date->format('d F Y') }}</div>
                        </div>
                        <div class="col-md-4">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Keterlambatan</div>
                            <div class="{{ $borrowing->return->late_days > 0 ? 'text-danger fw-bold' : 'text-success' }}" style="font-size:0.9rem">
                                {{ $borrowing->return->late_days > 0 ? $borrowing->return->late_days.' hari' : 'Tepat Waktu' }}
                            </div>
                        </div>
                        @if($borrowing->return->fine_amount > 0)
                        <div class="col-12">
                            <div class="p-3 rounded" style="background:#fef2f2;border:1px solid #fecaca">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div style="font-size:0.78rem;color:#dc2626;font-weight:700;text-transform:uppercase">Denda Keterlambatan</div>
                                        <div class="fw-bold text-danger fs-5">Rp{{ number_format($borrowing->return->fine_amount) }}</div>
                                    </div>
                                    @php $fc = match($borrowing->return->fine_status){ 'paid'=>'badge-returned','waived'=>'badge-reserved','unpaid'=>'badge-overdue',default=>'badge-inactive' };
                                    $fl = match($borrowing->return->fine_status){ 'paid'=>'Lunas','waived'=>'Dibebaskan','unpaid'=>'Belum Bayar',default=>$borrowing->return->fine_status }; @endphp
                                    <span class="badge-status {{ $fc }}" style="font-size:0.8rem">{{ $fl }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
