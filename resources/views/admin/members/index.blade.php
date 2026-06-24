@extends('layouts.admin')
@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Anggota')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-people me-2 text-primary"></i>Manajemen Anggota</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Anggota</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Anggota
    </a>
</div>

<div class="px-3 pb-4">
    <div class="content-card mb-3">
        <div class="card-body-custom">
            <form method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, NIS, nomor anggota..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <input type="text" name="class" class="form-control" placeholder="Kelas (mis: XII IPA 1)" value="{{ request('class') }}">
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Lulus</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header-custom">
            <i class="bi bi-people text-primary"></i>
            <h5>Daftar Anggota</h5>
            <span class="badge bg-primary ms-auto">{{ $members->total() }} anggota</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>No. Anggota / NIS</th>
                        <th>Nama & Kelas</th>
                        <th>Kontak</th>
                        <th>Status Keanggotaan</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $i => $member)
                    <tr>
                        <td>{{ $members->firstItem() + $i }}</td>
                        <td>
                            @if($member->photo)
                                <img src="{{ asset('storage/'.$member->photo) }}" class="avatar">
                            @else
                                <div class="avatar-placeholder">{{ strtoupper(substr($member->name, 0, 2)) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.8rem;color:#6366f1">{{ $member->member_number }}</div>
                            <div style="font-size:0.75rem;color:#94a3b8">NIS: {{ $member->nis ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.875rem">{{ $member->name }}</div>
                            <div style="font-size:0.78rem;color:#64748b">{{ $member->class ?? '-' }} | {{ $member->major ?? '-' }}</div>
                        </td>
                        <td>
                            <div style="font-size:0.82rem">{{ $member->phone ?? '-' }}</div>
                            <div style="font-size:0.75rem;color:#94a3b8">{{ $member->email ?? '' }}</div>
                        </td>
                        <td>
                            <div style="font-size:0.8rem">
                                Aktif s/d: <span class="{{ $member->expired_at && $member->expired_at->isPast() ? 'text-danger' : 'text-success' }} fw-semibold">
                                    {{ $member->expired_at?->format('d/m/Y') ?? '-' }}
                                </span>
                            </div>
                            @if($member->expired_at && $member->expired_at->isPast())
                                <div style="font-size:0.72rem;color:#ef4444">Kedaluwarsa</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $sc = match($member->status) { 'active'=>'badge-active','inactive'=>'badge-inactive','graduated'=>'badge-reserved',default=>'badge-inactive' };
                                $sl = match($member->status) { 'active'=>'Aktif','inactive'=>'Tidak Aktif','graduated'=>'Lulus',default=>$member->status };
                            @endphp
                            <span class="badge-status {{ $sc }}">{{ $sl }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('admin.members.show', $member) }}" class="btn btn-icon btn-outline-info" data-bs-toggle="tooltip" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-icon btn-outline-warning" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('admin.members.card', $member) }}" class="btn btn-icon btn-outline-success" data-bs-toggle="tooltip" title="Kartu Anggota" target="_blank"><i class="bi bi-credit-card"></i></a>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirmDelete(this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted">Belum ada anggota. <a href="{{ route('admin.members.create') }}">Daftarkan anggota pertama</a></p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($members->hasPages())
        <div class="card-body-custom border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="font-size:0.82rem;color:#64748b">Menampilkan {{ $members->firstItem() }}–{{ $members->lastItem() }} dari {{ $members->total() }} anggota</div>
            {{ $members->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
