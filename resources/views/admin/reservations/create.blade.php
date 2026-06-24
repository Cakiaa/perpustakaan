@extends('layouts.admin')
@section('title', 'Buat Reservasi')
@section('page-title', 'Buat Reservasi Buku')

@section('content')
<div class="page-header">
    <div>
        <h4><i class="bi bi-bookmark-plus me-2 text-warning"></i>Buat Reservasi</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.reservations.index') }}">Reservasi</a></li>
                <li class="breadcrumb-item active">Buat</li>
            </ol>
        </nav>
    </div>
</div>

<div class="px-3 pb-4">
    <div class="row g-3 justify-content-center">
        <div class="col-12 col-lg-6">
            <div class="content-card">
                <div class="card-header-custom"><i class="bi bi-bookmark-plus text-warning"></i><h5>Form Reservasi</h5></div>
                <div class="card-body-custom">
                    <form method="POST" action="{{ route('admin.reservations.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Cari Anggota <span class="text-danger">*</span></label>
                            <input type="text" id="memberSearch" class="form-control" placeholder="Nama atau nomor anggota...">
                            <div id="memberResults" class="list-group mt-1" style="display:none;position:absolute;z-index:999;width:calc(100% - 3rem)"></div>
                            <input type="hidden" name="member_id" id="memberId" required>
                            <div id="memberSelected" class="mt-2 d-none p-2 rounded" style="background:#f0f9ff;border:1px solid #bae6fd;font-size:0.85rem"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cari Buku <span class="text-danger">*</span></label>
                            <input type="text" id="bookSearch" class="form-control" placeholder="Judul buku...">
                            <div id="bookResults" class="list-group mt-1" style="display:none;position:absolute;z-index:999;width:calc(100% - 3rem)"></div>
                            <input type="hidden" name="book_id" id="bookId" required>
                            <div id="bookSelected" class="mt-2 d-none p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;font-size:0.85rem"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white flex-fill"><i class="bi bi-bookmark-check me-1"></i>Buat Reservasi</button>
                            <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setupSearch(inputId, resultsId, hiddenId, selectedId, url, labelFn, valueFn) {
    let timer;
    document.getElementById(inputId).addEventListener('input', function() {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) { document.getElementById(resultsId).style.display='none'; return; }
        timer = setTimeout(() => {
            fetch(`${url}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    const el = document.getElementById(resultsId);
                    if (!data.length) { el.style.display='none'; return; }
                    el.innerHTML = data.map(d => `<button type="button" class="list-group-item list-group-item-action" onclick="selectItem('${hiddenId}','${selectedId}','${inputId}','${resultsId}',${d.id},'${labelFn(d)}','${valueFn(d)}')">${valueFn(d)}</button>`).join('');
                    el.style.display='block';
                });
        }, 300);
    });
}

function selectItem(hiddenId, selectedId, inputId, resultsId, id, label, display) {
    document.getElementById(hiddenId).value = id;
    document.getElementById(inputId).value = label;
    document.getElementById(selectedId).innerHTML = `<i class="bi bi-check-circle-fill text-success me-1"></i>${display}`;
    document.getElementById(selectedId).classList.remove('d-none');
    document.getElementById(resultsId).style.display='none';
}

setupSearch('memberSearch','memberResults','memberId','memberSelected',
    '{{ route("admin.borrowings.search-member") }}',
    d => d.name,
    d => `<strong>${d.name}</strong> — ${d.member_number} | ${d.class||''}`
);

setupSearch('bookSearch','bookResults','bookId','bookSelected',
    '{{ route("admin.borrowings.search-book") }}',
    d => d.title,
    d => `<strong>${d.title}</strong> — ${d.author} (Tersedia: ${d.available_stock})`
);

document.addEventListener('click', e => {
    if (!e.target.closest('#memberSearch,#memberResults')) document.getElementById('memberResults').style.display='none';
    if (!e.target.closest('#bookSearch,#bookResults')) document.getElementById('bookResults').style.display='none';
});
</script>
@endpush
