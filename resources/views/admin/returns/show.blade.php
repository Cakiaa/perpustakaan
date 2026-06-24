@extends('layouts.admin')
@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-file-earmark-check me-2 text-success"></i>Detail Pengembalian</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.returns.index') }}">Pengembalian</a></li>
                <li class="breadcrumb-item active">{{ $return->return_number }}</li>
            </ol>
        </nav>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary no-print"><i class="bi bi-printer me-1"></i>Cetak Bukti</button>
</div>

<div class="px-3 pb-4" id="printArea">
    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="content-card mb-3">
                <div class="card-header-custom"><i class="bi bi-receipt text-success"></i><h5>Bukti Pengembalian</h5></div>
                <div class="card-body-custom">
                    @foreach([
                        ['No. Pengembalian', $return->return_number],
                        ['No. Peminjaman', $return->borrowing->borrow_number],
                        ['Anggota', $return->borrowing->member->name],
                        ['Kelas', $return->borrowing->member->class ?? '-'],
                        ['Tgl Pinjam', $return->borrowing->borrow_date->format('d F Y')],
                        ['Jatuh Tempo', $return->borrowing->due_date->format('d F Y')],
                        ['Tgl Kembali', $return->return_date->format('d F Y')],
                        ['Petugas', $return->user->name ?? '-'],
                    ] as [$label, $val])
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.82rem;color:#64748b">{{ $label }}</span>
                        <span class="fw-semibold" style="font-size:0.82rem">{{ $val }}</span>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f1f5f9!important">
                        <span style="font-size:0.82rem;color:#64748b">Keterlambatan</span>
                        <span class="{{ $return->late_days > 0 ? 'text-danger fw-bold' : 'text-success fw-semibold' }}" style="font-size:0.82rem">
                            {{ $return->late_days > 0 ? $return->late_days.' hari' : 'Tepat Waktu' }}
                        </span>
                    </div>

                    @if($return->fine_amount > 0)
                    <div class="mt-3 p-3 rounded" style="background:#fef2f2;border:1px solid #fecaca">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div style="font-size:0.75rem;color:#dc2626;font-weight:700;text-transform:uppercase">Total Denda</div>
                                <div class="fw-bold text-danger fs-5">Rp{{ number_format($return->fine_amount) }}</div>
                            </div>
                            @php $fc = match($return->fine_status){ 'paid'=>'badge-returned','waived'=>'badge-reserved','unpaid'=>'badge-overdue',default=>'badge-inactive' };
                            $fl = match($return->fine_status){ 'paid'=>'Lunas','waived'=>'Dibebaskan','unpaid'=>'Belum Bayar',default=>$return->fine_status }; @endphp
                            <span class="badge-status {{ $fc }}" style="font-size:0.85rem">{{ $fl }}</span>
                        </div>

                        @if($return->fine && $return->fine->status === 'unpaid')
                        <div class="mt-3 d-flex gap-2 no-print">
                            <form method="POST" action="{{ route('admin.fines.pay', $return->fine) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pembayaran denda?')">
                                    <i class="bi bi-cash me-1"></i>Bayar Denda
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#waiveModal">
                                <i class="bi bi-shield-check me-1"></i>Bebaskan Denda
                            </button>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="mt-3 p-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0">
                        <div class="d-flex align-items-center gap-2 text-success">
                            <i class="bi bi-check-circle-fill"></i>
                            <div class="fw-semibold" style="font-size:0.875rem">Tidak ada denda — pengembalian tepat waktu</div>
                        </div>
                    </div>
                    @endif

                    @if($return->notes)
                    <div class="mt-3 p-2 rounded" style="background:#f8fafc;font-size:0.82rem;color:#64748b">
                        <i class="bi bi-chat-left-text me-1"></i>{{ $return->notes }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="content-card">
                <div class="card-header-custom"><i class="bi bi-journals text-primary"></i><h5>Buku yang Dikembalikan</h5></div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Cover</th><th>Judul Buku</th><th>Kode</th><th>Kondisi Kembali</th></tr></thead>
                        <tbody>
                            @foreach($return->borrowing->details as $detail)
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
                                <td style="font-size:0.82rem">{{ $detail->condition_after ?? 'Baik' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if($return->fine && $return->fine->status === 'unpaid')
<div class="modal fade" id="waiveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.fines.waive', $return->fine) }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Bebaskan Denda</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label class="form-label">Alasan Pembebasan Denda <span class="text-danger">*</span></label>
                    <textarea name="notes" class="form-control" rows="3" required placeholder="Masukkan alasan pembebasan denda..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Bebaskan Denda</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
