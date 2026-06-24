<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; font-size: 14px; }
        .header h3 { margin: 4px 0 0; font-size: 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1e293b; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) td { background: #f8fafc; }
        .footer { margin-top: 20px; font-size: 10px; color: #64748b; }
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-borrowed { background: #dbeafe; color: #1d4ed8; }
        .badge-returned { background: #dcfce7; color: #15803d; }
        .badge-overdue { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
<div class="header">
    <h2>LAPORAN PEMINJAMAN BUKU</h2>
    <h3>{{ \App\Models\Setting::get('library_name') }} — {{ \App\Models\Setting::get('school_name') }}</h3>
    <div style="font-size:10px;color:#64748b;margin-top:4px">Dicetak: {{ now()->format('d F Y H:i') }}</div>
</div>

<table>
    <thead>
        <tr><th>No</th><th>No. Pinjam</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach($borrowings as $i => $b)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $b->borrow_number }}</td>
            <td>{{ $b->member->name }} ({{ $b->member->class }})</td>
            <td>{{ $b->details->first()?->book?->title ?? '-' }}</td>
            <td>{{ $b->borrow_date->format('d/m/Y') }}</td>
            <td>{{ $b->due_date->format('d/m/Y') }}</td>
            <td>{{ $b->return_date?->format('d/m/Y') ?? '-' }}</td>
            <td>
                @php $sc = match($b->status){ 'borrowed'=>'badge-borrowed','returned'=>'badge-returned','overdue'=>'badge-overdue',default=>'' };
                $sl = match($b->status){ 'borrowed'=>'Dipinjam','returned'=>'Dikembalikan','overdue'=>'Terlambat',default=>ucfirst($b->status) }; @endphp
                <span class="badge {{ $sc }}">{{ $sl }}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>Total: {{ $borrowings->count() }} peminjaman | Dikembalikan: {{ $borrowings->where('status','returned')->count() }} | Terlambat: {{ $borrowings->where('status','overdue')->count() }}</p>
</div>
</body>
</html>
