@extends('layouts.admin')
@section('title', 'Rak Penyimpanan')
@section('page-title', 'Rak Penyimpanan')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-box-seam me-2 text-primary"></i>Rak Penyimpanan</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Rak</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i>Tambah Rak</button>
</div>

<div class="px-3 pb-4">
    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-box-seam text-primary"></i><h5>Daftar Rak</h5><span class="badge bg-primary ms-auto">{{ $shelves->total() }} rak</span></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Kode</th><th>Nama Rak</th><th>Lokasi</th><th>Kapasitas</th><th>Jumlah Buku</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($shelves as $shelf)
                    <tr>
                        <td class="fw-bold text-primary" style="font-size:0.85rem">{{ $shelf->code }}</td>
                        <td style="font-size:0.85rem;font-weight:500">{{ $shelf->name }}</td>
                        <td style="font-size:0.82rem;color:#64748b">{{ $shelf->location ?? '-' }}</td>
                        <td style="font-size:0.82rem">{{ number_format($shelf->capacity) }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="flex:1;height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden">
                                    @php $pct = $shelf->capacity > 0 ? min(100, round($shelf->books_count/$shelf->capacity*100)) : 0; @endphp
                                    <div style="width:{{ $pct }}%;height:100%;background:{{ $pct>80?'#ef4444':($pct>50?'#f59e0b':'#10b981') }};border-radius:3px"></div>
                                </div>
                                <span style="font-size:0.8rem;font-weight:600">{{ $shelf->books_count }}</span>
                            </div>
                        </td>
                        <td><span class="badge-status {{ $shelf->status==='active'?'badge-active':'badge-inactive' }}">{{ $shelf->status==='active'?'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-icon btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $shelf->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                @if($shelf->books_count == 0)
                                <form method="POST" action="{{ route('admin.shelves.destroy', $shelf) }}" onsubmit="return confirmDelete(this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal{{ $shelf->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.shelves.update', $shelf) }}">
                                    @csrf @method('PUT')
                                    <div class="modal-header"><h5 class="modal-title">Edit Rak</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-4"><label class="form-label">Kode</label><input type="text" name="code" class="form-control" value="{{ $shelf->code }}" required></div>
                                            <div class="col-8"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ $shelf->name }}" required></div>
                                            <div class="col-8"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control" value="{{ $shelf->location }}"></div>
                                            <div class="col-4"><label class="form-label">Kapasitas</label><input type="number" name="capacity" class="form-control" value="{{ $shelf->capacity }}" min="1" required></div>
                                            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2">{{ $shelf->description }}</textarea></div>
                                            <div class="col-12"><label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="active" {{ $shelf->status==='active'?'selected':'' }}>Aktif</option>
                                                    <option value="inactive" {{ $shelf->status==='inactive'?'selected':'' }}>Nonaktif</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning text-white">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada rak tersimpan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.shelves.store') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Rak</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-4"><label class="form-label">Kode <span class="text-danger">*</span></label><input type="text" name="code" class="form-control" required></div>
                        <div class="col-8"><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-8"><label class="form-label">Lokasi</label><input type="text" name="location" class="form-control"></div>
                        <div class="col-4"><label class="form-label">Kapasitas</label><input type="number" name="capacity" class="form-control" value="100" min="1" required></div>
                        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                        <div class="col-12"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
