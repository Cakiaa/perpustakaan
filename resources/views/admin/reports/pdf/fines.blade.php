<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; padding: 0; }
    .header { background: #1e3a5f; color: white; padding: 14px 20px; margin-bottom: 12px; }
    .header h1 { margin: 0; font-size: 15px; }
    .header p { margin: 3px 0 0; font-size: 9px; opacity: 0.85; }
    .summary { display: flex; gap: 12px; padding: 0 20px 12px; border-bottom: 1px solid #e2e8f0; margin-bottom: 12px; }
    .summary-card { flex: 1; padding: 8px 10px; border-radius: 6px; text-align: center; }
    .card-unpaid { background: #fee2e2; color: #b91c1c; }
    .card-paid { background: #dcfce7; color: #15803d; }
    .card-neutral { background: #f1f5f9; color: #475569; }
    .summary-card .label { font-size: 8px; font-weight: 700; text-transform: uppercase; margin-bottom: 3px; }
    .summary-card .value { font-size: 13px; font-weight: 800; }
    table { width: 100%; border-collapse: collapse; margin: 0 20px; width: calc(100% - 40px); }
    th { background: #f1f5f9; padding: 7px 8px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; color: #475569; border-bottom: 2px solid #cbd5e1; }
    td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 9px; }
    tr:nth-child(even) td { background: #f8fafc; }
    .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 8px; font-weight: 700; }
    .badge-unpaid { background: #fee2e2; color: #b91c1c; }
    .badge-paid { background: #dcfce7; color: #15803d; }
    .badge-waived { background: #f1f5f9; color: #64748b; }
    .footer { padding: 10px 20px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; margin-top: 10px; text-align: center; }
</style>
</head>
<body>
<div class="header">
    <h1>Laporan Denda Keterlambatan</h1>
    <p>Sistem Informasi Perpustakaan — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</div>

<div class="summary">
    <div class="summary-card card-neutral">
        <div class="label">Total Denda</div>
        <div class="value">{{ $fines->count() }}</div>
    </div>
    <div class="summary-card card-unpaid">
        <div class="label">Belum Dibayar</div>
        <div class="value">Rp {{ number_format($totalUnpaid,0,',','.') }}</div>
    </div>
    <div class="summary-card card-paid">
        <div class="label">Sudah Dibayar</div>
        <div class="value">Rp {{ number_format($totalPaid,0,',','.') }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>No. Kembali</th>
            <th>Anggota</th>
            <th style="text-align:center">Telat</th>
            <th>Tarif/Hari</th>
            <th>Total Denda</th>
            <th>Tgl. Denda</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fines as $i => $fine)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $fine->return?->return_number ?? '-' }}</td>
            <td>{{ $fine->member?->name ?? '-' }}</td>
            <td style="text-align:center">{{ $fine->late_days }} hari</td>
            <td>Rp {{ number_format($fine->rate_per_day,0,',','.') }}</td>
            <td style="font-weight:700">Rp {{ number_format($fine->amount,0,',','.') }}</td>
            <td>{{ $fine->created_at->format('d/m/Y') }}</td>
            <td>
                <span class="badge badge-{{ $fine->status }}">
                    {{ match($fine->status) { 'unpaid'=>'Belum Bayar', 'paid'=>'Lunas', 'waived'=>'Dibebaskan', default=>$fine->status } }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">Dokumen ini digenerate otomatis oleh Sistem Informasi Perpustakaan &bull; {{ now()->format('d F Y') }}</div>
</body>
</html>
