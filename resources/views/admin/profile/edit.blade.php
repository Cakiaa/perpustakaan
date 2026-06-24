@extends('layouts.admin')
@section('title', 'Profil Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Profil Saya</h4>
        <div class="text-muted" style="font-size:0.875rem">Kelola informasi akun dan keamanan Anda</div>
    </div>
</div>

<div class="row g-4">
    <!-- Update Profile Info -->
    <div class="col-12 col-lg-6">
        <div class="content-card">
            <h6 class="fw-bold mb-1">Informasi Profil</h6>
            <p class="text-muted mb-4" style="font-size:0.85rem">Perbarui nama dan alamat email akun Anda.</p>

            @if(session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>Profil berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-warning mb-1" style="font-size:0.82rem"><i class="bi bi-exclamation-triangle me-1"></i>Email belum terverifikasi.</p>
                        <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-warning">Kirim ulang verifikasi</button>
                        </form>
                    </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="{{ $user->getRoleNames()->implode(', ') }}" disabled>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- Update Password -->
    <div class="col-12 col-lg-6">
        <div class="content-card">
            <h6 class="fw-bold mb-1">Ubah Password</h6>
            <p class="text-muted mb-4" style="font-size:0.85rem">Gunakan password yang kuat dan unik untuk keamanan akun.</p>

            @if(session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>Password berhasil diubah.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                    @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                    @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-warning text-dark"><i class="bi bi-shield-lock me-1"></i>Ubah Password</button>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="content-card mt-4 border-danger" style="border-color:#fca5a5!important">
            <h6 class="fw-bold mb-1 text-danger">Hapus Akun</h6>
            <p class="text-muted mb-3" style="font-size:0.85rem">Setelah akun dihapus, semua data akan hilang permanen.</p>
            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                <i class="bi bi-trash me-1"></i>Hapus Akun Saya
            </button>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.profile.destroy') }}">
                @csrf @method('DELETE')
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.</p>
                    <div class="mb-3">
                        <label class="form-label">Masukkan password untuk konfirmasi</label>
                        <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Password">
                        @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
