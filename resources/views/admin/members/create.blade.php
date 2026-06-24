@extends('layouts.admin')
@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-person-plus me-2 text-primary"></i>Tambah Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Anggota</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-person-badge text-primary"></i>
                        <h5>Data Anggota</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama lengkap sesuai KTP/identitas" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa">
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn') }}" placeholder="10 digit NISN" maxlength="10">
                                @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelas</label>
                                <input type="text" name="class" class="form-control" value="{{ old('class') }}" placeholder="mis: XII IPA 1">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jurusan</label>
                                <select name="major" class="form-select">
                                    <option value="">Pilih Jurusan</option>
                                    @foreach(['IPA','IPS','Bahasa','Teknik','Ekonomi','Umum'] as $major)
                                        <option value="{{ $major }}" {{ old('major') == $major ? 'selected' : '' }}>{{ $major }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="siswa@sekolah.sch.id">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-image text-primary"></i>
                        <h5>Foto Anggota</h5>
                    </div>
                    <div class="card-body-custom">
                        <div id="photoPreview" class="text-center mb-3" style="min-height:120px;background:#f8fafc;border-radius:8px;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-person-circle text-muted fs-1"></i>
                        </div>
                        <input type="file" name="photo" id="photoInput" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                        <div class="form-text">JPG, PNG, max 2MB</div>
                    </div>
                </div>

                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-shield-check text-primary"></i>
                        <h5>Status Keanggotaan</h5>
                    </div>
                    <div class="card-body-custom">
                        <div>
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-save me-1"></i>Daftarkan
                    </button>
                    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img src="${e.target.result}" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:3px solid #6366f1">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
