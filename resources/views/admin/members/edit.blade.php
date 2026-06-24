@extends('layouts.admin')
@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-person-gear me-2 text-warning"></i>Edit Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Anggota</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
    <span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:0.8rem;padding:0.5rem 0.75rem">{{ $member->member_number }}</span>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.members.update', $member) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="content-card">
                    <div class="card-header-custom">
                        <i class="bi bi-person-badge text-warning"></i>
                        <h5>Data Anggota</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $member->nis) }}">
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn', $member->nisn) }}" maxlength="10">
                                @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelas</label>
                                <input type="text" name="class" class="form-control" value="{{ old('class', $member->class) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jurusan</label>
                                <select name="major" class="form-select">
                                    <option value="">Pilih Jurusan</option>
                                    @foreach(['IPA','IPS','Bahasa','Teknik','Ekonomi','Umum'] as $major)
                                        <option value="{{ $major }}" {{ old('major', $member->major) == $major ? 'selected' : '' }}>{{ $major }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $member->email) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $member->address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-image text-warning"></i>
                        <h5>Foto Anggota</h5>
                    </div>
                    <div class="card-body-custom">
                        <div id="photoPreview" class="text-center mb-3">
                            @if($member->photo)
                                <img src="{{ asset('storage/'.$member->photo) }}" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:3px solid #6366f1">
                            @else
                                <div class="avatar-placeholder mx-auto" style="width:80px;height:80px;font-size:1.5rem">
                                    {{ strtoupper(substr($member->name,0,2)) }}
                                </div>
                            @endif
                        </div>
                        <input type="file" name="photo" class="form-control" accept="image/*" onchange="previewPhoto(this)">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                    </div>
                </div>

                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-shield-check text-warning"></i>
                        <h5>Status</h5>
                    </div>
                    <div class="card-body-custom">
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="graduated" {{ old('status', $member->status) == 'graduated' ? 'selected' : '' }}>Lulus</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-white flex-fill">
                        <i class="bi bi-save me-1"></i>Simpan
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
