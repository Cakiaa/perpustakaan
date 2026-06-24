@extends('layouts.admin')
@section('title', 'Proses Pengembalian')
@section('page-title', 'Proses Pengembalian Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-arrow-left-circle me-2 text-success"></i>Proses Pengembalian</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.returns.index') }}">Pengembalian</a></li>
                <li class="breadcrumb-item active">Proses</li>
            </ol>
        </nav>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3">
        <!-- Cari Peminjaman -->
        <div class="col-12 col-lg-5">
            <div class="content-card mb-3">
                <div class="card-header-custom"><i class="bi bi-search text-success"></i><h5>Cari Peminjaman</h5></div>
                <div class="card-body-custom">
                    <div class="mb-3">
                        <label class="form-label">Nomor Pinjam / Nama Anggota</label>
                        <div class="input-group">
                            <input type="text" id="borrowSearch" class="form-control" placeholder="Ketik no. pinjam atau nama...">
                            <button type="button" onclick="searchBorrow()" class="btn btn-success"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    <div id="borrowResults" class="list-group"></div>
                </div>
            </div>
        </div>

        <!-- Form Pengembalian -->
        <div class="col-12 col-lg-7">
            @if($borrowing)
            <form method="POST" action="{{ route('admin.returns.store') }}">
                @csrf
                <input type="hidden" name="borrowing_id" value="{{ $borrowing->id }}">

                <!-- Info Peminjaman -->
                <div class="content-card mb-3">
                    <div class="card-header-custom"><i class="bi bi-info-circle text-success"></i><h5>Detail Peminjaman</h5></div>
                    <div class="card-body-custom">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">No. Pinjam</div>
                                <div class="fw-bold text-primary">{{ $borrowing->borrow_number }}</div>
                            </div>
                            <div class="col-6">
                                <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Anggota</div>
                                <div class="fw-bold">{{ $borrowing->member->name }}</div>
                            </div>
                            <div class="col-6">
                                <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Tgl Pinjam</div>
                                <div>{{ $borrowing->borrow_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-6">
                                <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase">Jatuh Tempo</div>
                                <div class="{{ $borrowing->isOverdue() ? 'text-danger fw-bold' : '' }}">{{ $borrowing->due_date->format('d/m/Y') }}</div>
                            </div>
                        </div>

                        <!-- Buku -->
                        @foreach($borrowing->details as $detail)
                        <div class="d-flex align-items-center gap-2 p-2 mb-1 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
                            <div style="width:28px;height:35px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:3px;display:flex;align-items:center;justify-content:center;color:white;font-size:0.7rem;flex-shrink:0"><i class="bi bi-book"></i></div>
                            <div>
                                <div class="fw-semibold" style="font-size:0.82rem">{{ $detail->book->title }}</div>
                                <div style="font-size:0.72rem;color:#64748b">{{ $detail->book->code }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Form -->
                <div class="content-card mb-3">
                    <div class="card-header-custom"><i class="bi bi-calendar-check text-success"></i><h5>Data Pengembalian</h5></div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                            <input type="date" name="return_date" id="returnDate" class="form-control @error('return_date') is-invalid @enderror"
                                value="{{ old('return_date', today()->format('Y-m-d')) }}"
                                onchange="calculateFine(this.value)" required>
                            @error('return_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Fine Calculator -->
                        <div id="fineInfo" class="p-3 rounded mb-3 d-none" style="background:#fef2f2;border:1px solid #fecaca">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div style="font-size:0.75rem;color:#dc2626;font-weight:700;text-transform:uppercase">Denda Keterlambatan</div>
                                    <div style="font-size:0.8rem;color:#64748b" id="fineDays"></div>
                                </div>
                                <div class="fw-bold text-danger fs-5" id="fineAmount">Rp0</div>
                            </div>
                        </div>

                        <div id="okInfo" class="p-3 rounded mb-3 d-none" style="background:#f0fdf4;border:1px solid #bbf7d0">
                            <div class="d-flex align-items-center gap-2 text-success">
                                <i class="bi bi-check-circle-fill"></i>
                                <div style="font-size:0.875rem;font-weight:600">Pengembalian tepat waktu — tidak ada denda</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Kondisi buku, catatan lain..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Proses Pengembalian
                        </button>
                    </div>
                </div>
            </form>
            @else
            <div class="content-card">
                <div class="card-body-custom text-center py-5">
                    <i class="bi bi-arrow-left-circle fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Cari peminjaman aktif</h5>
                    <p class="text-muted" style="font-size:0.875rem">Ketik nomor peminjaman atau nama anggota di kolom pencarian untuk memproses pengembalian.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dueDate = new Date('{{ $borrowing?->due_date?->format("Y-m-d") ?? "" }}');
const finePerDay = {{ $finePerDay }};

function calculateFine(returnDateStr) {
    if (!returnDateStr || !dueDate) return;
    const returnDate = new Date(returnDateStr);
    const diffDays = Math.floor((returnDate - dueDate) / (1000 * 60 * 60 * 24));

    if (diffDays > 0) {
        const fine = diffDays * finePerDay;
        document.getElementById('fineInfo').classList.remove('d-none');
        document.getElementById('okInfo').classList.add('d-none');
        document.getElementById('fineDays').textContent = diffDays + ' hari × Rp' + finePerDay.toLocaleString('id-ID') + '/hari';
        document.getElementById('fineAmount').textContent = 'Rp' + fine.toLocaleString('id-ID');
    } else {
        document.getElementById('fineInfo').classList.add('d-none');
        document.getElementById('okInfo').classList.remove('d-none');
    }
}

@if($borrowing)
calculateFine(document.getElementById('returnDate').value);
@endif

let searchTimer;
document.getElementById('borrowSearch').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => searchBorrow(), 400);
});

function searchBorrow() {
    const q = document.getElementById('borrowSearch').value.trim();
    if (!q) return;
    fetch(`{{ route('admin.returns.search-borrowing') }}?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('borrowResults');
            if (!data.length) {
                el.innerHTML = '<div class="list-group-item text-muted text-center py-2">Tidak ada peminjaman aktif ditemukan</div>';
                return;
            }
            el.innerHTML = data.map(b => `
                <a href="{{ route('admin.returns.create') }}?borrowing_id=${b.id}" class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between">
                        <div class="fw-semibold" style="font-size:0.85rem">${b.borrow_number}</div>
                        <span class="badge ${b.status==='overdue' ? 'bg-danger' : 'bg-primary'}">${b.status==='overdue'?'Terlambat':'Dipinjam'}</span>
                    </div>
                    <div style="font-size:0.78rem;color:#64748b">${b.member_name} | Jatuh tempo: ${b.due_date}</div>
                </a>`).join('');
        });
}
</script>
@endpush
