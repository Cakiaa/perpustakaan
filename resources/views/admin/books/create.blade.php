@extends('layouts.admin')
@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <!-- Main Form -->
            <div class="col-12 col-lg-8">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-info-circle text-primary"></i>
                        <h5>Informasi Buku</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Masukkan judul buku" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penulis <span class="text-danger">*</span></label>
                                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author') }}" placeholder="Nama penulis" required>
                                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror" value="{{ old('isbn') }}" placeholder="978-...">
                                @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penerbit</label>
                                <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}" placeholder="Nama penerbit">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="publish_year" class="form-control" value="{{ old('publish_year') }}" min="1900" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Halaman</label>
                                <input type="number" name="pages" class="form-control" value="{{ old('pages') }}" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Bahasa</label>
                                <select name="language" class="form-select">
                                    <option value="Indonesia" {{ old('language') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                    <option value="Inggris" {{ old('language') == 'Inggris' ? 'selected' : '' }}>Inggris</option>
                                    <option value="Arab" {{ old('language') == 'Arab' ? 'selected' : '' }}>Arab</option>
                                    <option value="Lainnya" {{ old('language') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Sinopsis singkat buku...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Form -->
            <div class="col-12 col-lg-4">
                <!-- Cover Upload -->
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-image text-primary"></i>
                        <h5>Cover Buku</h5>
                    </div>
                    <div class="card-body-custom">
                        <div id="coverPreview" class="text-center mb-3" style="min-height:120px;background:#f8fafc;border-radius:8px;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-image text-muted fs-2"></i>
                        </div>
                        <input type="file" name="cover" id="coverInput" class="form-control" accept="image/*" onchange="previewCover(this)">
                        <div class="form-text">JPG, PNG, max 2MB</div>
                    </div>
                </div>

                <!-- Categorization -->
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-tags text-primary"></i>
                        <h5>Kategori & Lokasi</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rak Penyimpanan</label>
                            <select name="shelf_id" class="form-select">
                                <option value="">Pilih Rak</option>
                                @foreach($shelves as $shelf)
                                    <option value="{{ $shelf->id }}" {{ old('shelf_id') == $shelf->id ? 'selected' : '' }}>{{ $shelf->code }} - {{ $shelf->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 1) }}" min="1" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                                <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                                <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>Hilang</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-save me-1"></i>Simpan Buku
                    </button>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function previewCover(input) {
    const preview = document.getElementById('coverPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img src="${e.target.result}" style="max-height:150px;max-width:100%;border-radius:6px">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
