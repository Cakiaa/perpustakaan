@extends('layouts.admin')
@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-gear me-2 text-primary"></i>Pengaturan Sistem</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Pengaturan</li></ol></nav>
    </div>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <!-- General Settings -->
            <div class="col-12 col-lg-6">
                <div class="content-card mb-3">
                    <div class="card-header-custom"><i class="bi bi-building text-primary"></i><h5>Informasi Sekolah</h5></div>
                    <div class="card-body-custom">
                        @foreach($settings->get('general', collect()) as $setting)
                        <div class="mb-3">
                            <label class="form-label">{{ $setting->label }}</label>
                            @if($setting->type === 'textarea')
                                <textarea name="{{ $setting->key }}" class="form-control" rows="2">{{ $setting->value }}</textarea>
                            @elseif($setting->type === 'email')
                                <input type="email" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                            @else
                                <input type="{{ $setting->type }}" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Borrowing Settings -->
            <div class="col-12 col-lg-6">
                <div class="content-card mb-3">
                    <div class="card-header-custom"><i class="bi bi-arrow-right-circle text-warning"></i><h5>Pengaturan Peminjaman</h5></div>
                    <div class="card-body-custom">
                        @foreach($settings->get('borrowing', collect()) as $setting)
                        <div class="mb-3">
                            <label class="form-label">{{ $setting->label }}</label>
                            <div class="input-group">
                                <input type="{{ $setting->type }}" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}" min="0">
                                @if(str_contains($setting->key, 'fine')) <span class="input-group-text">Rp/hari</span>
                                @elseif(str_contains($setting->key, 'days') || str_contains($setting->key, 'books')) <span class="input-group-text">{{ str_contains($setting->key,'days')?'hari':'buku' }}</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="content-card mb-3">
                    <div class="card-header-custom"><i class="bi bi-person-badge text-success"></i><h5>Pengaturan Keanggotaan</h5></div>
                    <div class="card-body-custom">
                        @foreach($settings->get('member', collect()) as $setting)
                        <div class="mb-3">
                            <label class="form-label">{{ $setting->label }}</label>
                            <div class="input-group">
                                <input type="{{ $setting->type }}" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}" min="1">
                                <span class="input-group-text">tahun</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
