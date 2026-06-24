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
    .badge-active { background: #dcfce7; color: #15803d; }
    .badge-inactive { background: #f1f5f9; color: #64748b; }
    .badge-expired { background: #fee2e2; color: #b91c1c; }
    .badge-suspended { background: #fef3c7; color: #92400e; }
    .footer { padding: 10px 20px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; margin-top: 10px; text-align: center; }
</style>
</head>
<body>
<div class="header">
    <h1>Laporan Data Anggota</h1>
    <p>Sistem Informasi Perpustakaan — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</div>
<div class="meta">
    <span>Total Anggota: {{ $members->count() }}</span>
    <span>Aktif: {{ $members->where('status','active')->count() }}</span>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>No. Anggota</th>
            <th>Nama</th>
            <th>Kelas/Jabatan</th>
            <th>Jenis</th>
            <th>Berlaku s.d.</th>
            <th style="text-align:center">Pinjaman</th>
            <th>Denda Unpaid</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($members as $i => $member)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $member->member_number }}</td>
            <td>{{ $member->name }}</td>
            <td>{{ $member->class ?? $member->position ?? '-' }}</td>
            <td>{{ $member->type === 'student' ? 'Siswa' : 'Guru/Staf' }}</td>
            <td>{{ $member->valid_until ? \Carbon\Carbon::parse($member->valid_until)->format('d/m/Y') : '-' }}</td>
            <td style="text-align:center">{{ $member->total_borrowings }}</td>
            <td>{{ $member->fines->sum('amount') > 0 ? 'Rp '.number_format($member->fines->sum('amount'),0,',','.') : '-' }}</td>
            <td>
                <span class="badge badge-{{ $member->status }}">
                    {{ match($member->status) { 'active'=>'Aktif', 'inactive'=>'Nonaktif', 'expired'=>'Kadaluarsa', 'suspended'=>'Diblokir', default=>$member->status } }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">Dokumen ini digenerate otomatis oleh Sistem Informasi Perpustakaan &bull; {{ now()->format('d F Y') }}</div>
</body>
</html>
