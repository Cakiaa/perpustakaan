@extends('layouts.admin')
@section('title', 'Buat Peminjaman')
@section('page-title', 'Buat Peminjaman Baru')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-plus-circle me-2 text-primary"></i>Buat Peminjaman</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.borrowings.index') }}">Peminjaman</a></li>
                <li class="breadcrumb-item active">Buat Baru</li>
            </ol>
        </nav>
    </div>
</div>

<div class="px-3 pb-4">
    <form method="POST" action="{{ route('admin.borrowings.store') }}" id="borrowingForm">
        @csrf
        <div class="row g-3">
            <!-- Cari Anggota -->
            <div class="col-12 col-lg-6">
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <i class="bi bi-person-badge text-primary"></i>
                        <h5>Data Anggota</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label">Cari Anggota <span class="text-danger">*</span></label>
                            <input type="text" id="memberSearch" class="form-control" placeholder="Ketik nama, NIS, atau nomor anggota...">
                            <div id="memberResults" class="list-group mt-1" style="display:none;position:absolute;z-index:1000;width:calc(100% - 3rem)"></div>
                        </div>
                        <input type="hidden" name="member_id" id="memberId">
                        <div id="memberInfo" class="rounded p-3 d-none" style="background:#f8fafc;border:1.5px solid #e2e8f0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-placeholder flex-shrink-0" id="memberAvatar"></div>
                                <div>
                                    <div class="fw-bold" id="memberName"></div>
                                    <div style="font-size:0.8rem;color:#64748b" id="memberClass"></div>
                                    <div style="font-size:0.78rem;color:#6366f1;font-weight:600" id="memberNumber"></div>
                                </div>
                                <button type="button" onclick="clearMember()" class="btn btn-icon btn-outline-danger ms-auto"><i class="bi bi-x"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tanggal -->
                <div class="content-card">
                    <div class="card-header-custom">
                        <i class="bi bi-calendar3 text-primary"></i>
                        <h5>Tanggal Peminjaman</h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="borrow_date" class="form-control" value="{{ today()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" class="form-control" id="dueDate" value="{{ today()->addDays($maxDays)->format('Y-m-d') }}" required>
                                <div class="form-text">Maks. {{ $maxDays }} hari</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Catatan peminjaman (opsional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilih Buku -->
            <div class="col-12 col-lg-6">
                <div class="content-card">
                    <div class="card-header-custom">
                        <i class="bi bi-journals text-primary"></i>
                        <h5>Pilih Buku</h5>
                        <span class="badge bg-secondary ms-auto">Maks. {{ $maxBooks }} buku</span>
                    </div>
                    <div class="card-body-custom">
                        <div class="mb-3">
                            <label class="form-label">Cari Buku</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="bookSearch" class="form-control" placeholder="Judul, kode, atau ISBN...">
                            </div>
                            <div id="bookResults" class="list-group mt-1" style="display:none;position:absolute;z-index:1000;width:calc(100% - 3rem)"></div>
                        </div>

                        <div id="selectedBooks" class="mb-3">
                            <div class="text-muted text-center py-3 border border-dashed rounded" id="emptyBooks">
                                <i class="bi bi-journals fs-3 d-block mb-2"></i>Belum ada buku dipilih
                            </div>
                        </div>

                        <div id="bookInputs"></div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i>Proses Peminjaman
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const MAX_BOOKS = {{ $maxBooks }};
let selectedBooks = [];

// Member search
let memberTimer;
document.getElementById('memberSearch').addEventListener('input', function() {
    clearTimeout(memberTimer);
    const q = this.value.trim();
    if (q.length < 2) { hideResults('memberResults'); return; }
    memberTimer = setTimeout(() => {
        fetch(`{{ route('admin.borrowings.search-member') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => showMemberResults(data));
    }, 300);
});

function showMemberResults(members) {
    const el = document.getElementById('memberResults');
    if (!members.length) { el.style.display = 'none'; return; }
    el.innerHTML = members.map(m => `
        <button type="button" class="list-group-item list-group-item-action" onclick="selectMember(${m.id},'${m.name}','${m.class||''}','${m.member_number}','${m.nis||''}')">
            <div class="fw-semibold" style="font-size:0.85rem">${m.name}</div>
            <div style="font-size:0.75rem;color:#64748b">${m.class||''} | ${m.member_number}</div>
        </button>`).join('');
    el.style.display = 'block';
}

function selectMember(id, name, cls, number, nis) {
    document.getElementById('memberId').value = id;
    document.getElementById('memberSearch').value = name;
    document.getElementById('memberName').textContent = name;
    document.getElementById('memberClass').textContent = cls + (nis ? ' | NIS: '+nis : '');
    document.getElementById('memberNumber').textContent = number;
    document.getElementById('memberAvatar').textContent = name.substring(0,2).toUpperCase();
    document.getElementById('memberInfo').classList.remove('d-none');
    hideResults('memberResults');
}

function clearMember() {
    document.getElementById('memberId').value = '';
    document.getElementById('memberSearch').value = '';
    document.getElementById('memberInfo').classList.add('d-none');
}

// Book search
let bookTimer;
document.getElementById('bookSearch').addEventListener('input', function() {
    clearTimeout(bookTimer);
    const q = this.value.trim();
    if (q.length < 2) { hideResults('bookResults'); return; }
    bookTimer = setTimeout(() => {
        fetch(`{{ route('admin.borrowings.search-book') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => showBookResults(data));
    }, 300);
});

function showBookResults(books) {
    const el = document.getElementById('bookResults');
    if (!books.length) { el.style.display = 'none'; return; }
    el.innerHTML = books.map(b => `
        <button type="button" class="list-group-item list-group-item-action" onclick="addBook(${b.id},'${b.title.replace(/'/g,"\\'")}','${b.author}','${b.code}',${b.available_stock})">
            <div class="fw-semibold" style="font-size:0.85rem">${b.title}</div>
            <div style="font-size:0.75rem;color:#64748b">${b.author} | ${b.code} | Tersedia: ${b.available_stock}</div>
        </button>`).join('');
    el.style.display = 'block';
}

function addBook(id, title, author, code, stock) {
    if (selectedBooks.find(b => b.id === id)) {
        alert('Buku ini sudah ditambahkan.');
        hideResults('bookResults');
        return;
    }
    if (selectedBooks.length >= MAX_BOOKS) {
        alert(`Maksimal ${MAX_BOOKS} buku per peminjaman.`);
        hideResults('bookResults');
        return;
    }
    selectedBooks.push({id, title, author, code});
    renderBooks();
    document.getElementById('bookSearch').value = '';
    hideResults('bookResults');
}

function removeBook(id) {
    selectedBooks = selectedBooks.filter(b => b.id !== id);
    renderBooks();
}

function renderBooks() {
    const container = document.getElementById('selectedBooks');
    const inputContainer = document.getElementById('bookInputs');
    const empty = document.getElementById('emptyBooks');

    if (!selectedBooks.length) {
        container.innerHTML = `<div class="text-muted text-center py-3 border border-dashed rounded" id="emptyBooks"><i class="bi bi-journals fs-3 d-block mb-2"></i>Belum ada buku dipilih</div>`;
        inputContainer.innerHTML = '';
        return;
    }

    container.innerHTML = selectedBooks.map((b,i) => `
        <div class="d-flex align-items-center gap-2 p-2 mb-2 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
            <div style="width:32px;height:40px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:4px;display:flex;align-items:center;justify-content:center;color:white;font-size:0.75rem;flex-shrink:0">
                <i class="bi bi-book"></i>
            </div>
            <div style="flex:1;min-width:0">
                <div class="fw-semibold text-truncate" style="font-size:0.85rem">${b.title}</div>
                <div style="font-size:0.75rem;color:#64748b">${b.author} | ${b.code}</div>
            </div>
            <button type="button" onclick="removeBook(${b.id})" class="btn btn-icon btn-outline-danger" style="width:28px;height:28px">
                <i class="bi bi-x" style="font-size:0.9rem"></i>
            </button>
        </div>`).join('');

    inputContainer.innerHTML = selectedBooks.map(b => `<input type="hidden" name="book_ids[]" value="${b.id}">`).join('');
}

function hideResults(id) {
    const el = document.getElementById(id);
    setTimeout(() => { el.style.display = 'none'; }, 200);
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#memberSearch') && !e.target.closest('#memberResults')) hideResults('memberResults');
    if (!e.target.closest('#bookSearch') && !e.target.closest('#bookResults')) hideResults('bookResults');
});

document.getElementById('borrowingForm').addEventListener('submit', function(e) {
    if (!document.getElementById('memberId').value) {
        e.preventDefault(); alert('Pilih anggota terlebih dahulu.');
    }
    if (!selectedBooks.length) {
        e.preventDefault(); alert('Pilih minimal 1 buku.');
    }
});
</script>
@endpush
