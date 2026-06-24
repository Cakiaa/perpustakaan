@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-person-gear me-2 text-primary"></i>Manajemen Pengguna</h4>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li><li class="breadcrumb-item active">Pengguna</li></ol></nav>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="bi bi-plus-lg me-1"></i>Tambah Pengguna</button>
</div>

<div class="px-3 pb-4">
    <div class="content-card">
        <div class="card-header-custom"><i class="bi bi-people text-primary"></i><h5>Daftar Pengguna</h5><span class="badge bg-primary ms-auto">{{ $users->total() }}</span></div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Peran</th><th>Telepon</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td>{{ $users->firstItem()+$i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-placeholder" style="background:{{ ['#6366f1','#10b981','#f59e0b','#ef4444'][$i%4] }}">{{ strtoupper(substr($user->name,0,2)) }}</div>
                                <div class="fw-semibold" style="font-size:0.875rem">{{ $user->name }}
                                    @if($user->id === auth()->id()) <span class="badge bg-primary" style="font-size:0.65rem">Anda</span> @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:0.85rem">{{ $user->email }}</td>
                        <td>
                            @php $roleColors = ['super_admin'=>'#6366f1','petugas'=>'#10b981','kepala_sekolah'=>'#f59e0b']; $role = $user->roles->first()?->name; @endphp
                            @if($role)
                                <span class="badge-status" style="background:{{ ($roleColors[$role] ?? '#64748b').'22' }};color:{{ $roleColors[$role] ?? '#64748b' }}">
                                    {{ str_replace('_',' ',ucwords($role,'_')) }}
                                </span>
                            @endif
                        </td>
                        <td style="font-size:0.82rem">{{ $user->phone ?? '-' }}</td>
                        <td><span class="badge-status {{ $user->status==='active'?'badge-active':'badge-inactive' }}">{{ $user->status==='active'?'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-icon btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirmDelete(this)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                                    @csrf @method('PUT')
                                    <div class="modal-header"><h5 class="modal-title">Edit Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
                                            <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
                                            <div class="col-12"><label class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label><input type="password" name="password" class="form-control"></div>
                                            <div class="col-12"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                                            <div class="col-6"><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}"></div>
                                            <div class="col-6"><label class="form-label">Peran</label>
                                                <select name="role" class="form-select" required>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name)?'selected':'' }}>{{ str_replace('_',' ',ucwords($role->name,'_')) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12"><label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="active" {{ $user->status==='active'?'selected':'' }}>Aktif</option>
                                                    <option value="inactive" {{ $user->status==='inactive'?'selected':'' }}>Nonaktif</option>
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
                    <tr><td colspan="7" class="text-center py-5 text-muted">Tidak ada pengguna</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="card-body-custom border-top">{{ $users->links('vendor.pagination.bootstrap-5') }}</div>
        @endif
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required minlength="8"></div>
                        <div class="col-12"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Peran <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ str_replace('_',' ',ucwords($role->name,'_')) }}</option>
                                @endforeach
                            </select>
                        </div>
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
