@extends('layouts.admin')
@section('title', 'Kategori Buku')
@section('page-title', 'Kategori Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-tags me-2 text-primary"></i>Kategori Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</button>
</div>

<div class="px-3 pb-4">
    <div class="row g-3 mb-4">
        @foreach($categories as $cat)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="content-card h-100">
                <div class="card-body-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:42px;height:42px;border-radius:10px;background:{{ $cat->color }}22;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:{{ $cat->color }}">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:0.9rem">{{ $cat->name }}</div>
                            <div style="font-size:0.75rem;color:#94a3b8">{{ $cat->code }}</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size:0.8rem;color:#64748b">{{ $cat->books_count }} buku</span>
                        <span class="badge-status {{ $cat->status==='active'?'badge-active':'badge-inactive' }}">{{ $cat->status==='active'?'Aktif':'Nonaktif' }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-outline-warning flex-fill" data-bs-toggle="modal" data-bs-target="#editModal{{ $cat->id }}"><i class="bi bi-pencil me-1"></i>Edit</button>
                        @if($cat->books_count == 0)
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirmDelete(this)">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.categories.update', $cat) }}">
                        @csrf @method('PUT')
                        <div class="modal-header"><h5 class="modal-title">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-8">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Kode</label>
                                    <input type="text" name="code" class="form-control" value="{{ $cat->code }}" required maxlength="10">
                                </div>
                                <div class="col-8">
                                    <label class="form-label">Deskripsi</label>
                                    <input type="text" name="description" class="form-control" value="{{ $cat->description }}">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Warna</label>
                                    <input type="color" name="color" class="form-control form-control-color w-100" value="{{ $cat->color }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" {{ $cat->status==='active'?'selected':'' }}>Aktif</option>
                                        <option value="inactive" {{ $cat->status==='inactive'?'selected':'' }}>Nonaktif</option>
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
        @endforeach
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" required maxlength="10" placeholder="MIS: FKS">
                        </div>
                        <div class="col-8">
                            <label class="form-label">Deskripsi</label>
                            <input type="text" name="description" class="form-control">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Warna</label>
                            <input type="color" name="color" class="form-control form-control-color w-100" value="#6366f1">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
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
