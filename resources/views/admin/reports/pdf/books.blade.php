<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; padding: 0; }
    .header { background: #1e3a5f; color: white; padding: 14px 20px; margin-bottom: 16px; }
    .header h1 { margin: 0; font-size: 15px; }
    .header p { margin: 3px 0 0; font-size: 9px; opacity: 0.85; }
    .meta { display: flex; justify-content: space-between; padding: 0 20px 12px; font-size: 9px; color: #64748b; border-bottom: 1px solid #e2e8f0; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; margin: 0 20px; width: calc(100% - 40px); }
    th { background: #f1f5f9; padding: 7px 8px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; color: #475569; border-bottom: 2px solid #cbd5e1; }
    td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 9px; }
    tr:nth-child(even) td { background: #f8fafc; }
    .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 8px; font-weight: 700; }
    .badge-available { background: #dcfce7; color: #15803d; }
    .badge-unavailable { background: #fee2e2; color: #b91c1c; }
    .badge-damaged { background: #fef3c7; color: #92400e; }
    .footer { padding: 10px 20px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; margin-top: 10px; text-align: center; }
</style>
</head>
<body>
<div class="header">
    <h1>Laporan Data Buku</h1>
    <p>Sistem Informasi Perpustakaan — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</div>
<div class="meta">
    <span>Total Buku: {{ $books->count() }}</span>
    <span>Total Dipinjam: {{ $books->sum('total_borrowed') }}×</span>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Kode</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Kategori</th>
            <th>Rak</th>
            <th style="text-align:center">Stok</th>
            <th style="text-align:center">Tersedia</th>
            <th style="text-align:center">Dipinjam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $i => $book)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $book->code }}</td>
            <td style="max-width:120px">{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category?->name ?? '-' }}</td>
            <td>{{ $book->shelf?->code ?? '-' }}</td>
            <td style="text-align:center">{{ $book->stock }}</td>
            <td style="text-align:center">{{ $book->available_stock }}</td>
            <td style="text-align:center">{{ $book->total_borrowed }}</td>
            <td>
                <span class="badge badge-{{ $book->status === 'available' ? 'available' : ($book->status === 'damaged' ? 'damaged' : 'unavailable') }}">
                    {{ match($book->status) { 'available'=>'Tersedia', 'unavailable'=>'Tidak Tersedia', 'damaged'=>'Rusak', 'lost'=>'Hilang', default=>$book->status } }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">Dokumen ini digenerate otomatis oleh Sistem Informasi Perpustakaan &bull; {{ now()->format('d F Y') }}</div>
</body>
</html>
