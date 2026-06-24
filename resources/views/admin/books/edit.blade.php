@extends('layouts.admin')
@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Buku</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
    <span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:0.8rem;padding:0.5rem 0.75rem">{{ $book->code }}</span>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-info-circle text-warning"></i>
                        <h5>Informasi Buku</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $book->title) }}" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penulis <span class="text-danger">*</span></label>
                                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', $book->author) }}" required>
                                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror" value="{{ old('isbn', $book->isbn) }}">
                                @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penerbit</label>
                                <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="publish_year" class="form-control" value="{{ old('publish_year', $book->publish_year) }}" min="1900" max="{{ date('Y') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Halaman</label>
                                <input type="number" name="pages" class="form-control" value="{{ old('pages', $book->pages) }}" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Bahasa</label>
                                <select name="language" class="form-select">
                                    @foreach(['Indonesia','Inggris','Arab','Lainnya'] as $lang)
                                        <option value="{{ $lang }}" {{ old('language', $book->language) == $lang ? 'selected' : '' }}>{{ $lang }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $book->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-image text-warning"></i>
                        <h5>Cover Buku</h5>
                    </div>
                    <div class="card-body-custom">
                        <div id="coverPreview" class="text-center mb-3">
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" style="max-height:150px;border-radius:6px;max-width:100%">
                            @else
                                <div style="height:120px;background:#f8fafc;border-radius:8px;display:flex;align-items:center;justify-content:center">
                                    <i class="bi bi-image text-muted fs-2"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="cover" id="coverInput" class="form-control" accept="image/*" onchange="previewCover(this)">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah cover</div>
                    </div>
                </div>

                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-tags text-warning"></i>
                        <h5>Kategori & Lokasi</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rak Penyimpanan</label>
                            <select name="shelf_id" class="form-select">
                                <option value="">Pilih Rak</option>
                                @foreach($shelves as $shelf)
                                    <option value="{{ $shelf->id }}" {{ old('shelf_id', $book->shelf_id) == $shelf->id ? 'selected' : '' }}>{{ $shelf->code }} - {{ $shelf->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock) }}" min="0" required>
                        </div>
                        <div>
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                @foreach(['available'=>'Tersedia','unavailable'=>'Tidak Tersedia','damaged'=>'Rusak','lost'=>'Hilang'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('status', $book->status) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-white flex-fill">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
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
