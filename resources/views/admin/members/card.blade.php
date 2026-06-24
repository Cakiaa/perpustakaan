<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota — {{ $member->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card-wrapper { display: flex; flex-direction: column; gap: 20px; }
        .member-card {
            width: 85.6mm; min-height: 53.98mm;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 12px; padding: 16px; color: white;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            position: relative; overflow: hidden;
        }
        .member-card::before {
            content: ''; position: absolute; top: -30px; right: -30px;
            width: 120px; height: 120px; border-radius: 50%;
            background: rgba(99,102,241,0.3);
        }
        .member-card::after {
            content: ''; position: absolute; bottom: -20px; left: -20px;
            width: 80px; height: 80px; border-radius: 50%;
            background: rgba(99,102,241,0.2);
        }
        .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .school-name { font-size: 7pt; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
        .library-name { font-size: 9pt; font-weight: bold; color: #f1f5f9; }
        .card-body { display: flex; gap: 12px; align-items: center; }
        .photo {
            width: 50px; height: 60px; border-radius: 6px; object-fit: cover;
            border: 2px solid rgba(255,255,255,0.3); flex-shrink: 0;
        }
        .photo-placeholder {
            width: 50px; height: 60px; border-radius: 6px; flex-shrink: 0;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 18pt; font-weight: bold; color: white;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .info { flex: 1; }
        .member-name { font-size: 11pt; font-weight: bold; color: #f1f5f9; margin-bottom: 2px; }
        .member-detail { font-size: 7pt; color: #94a3b8; margin-bottom: 1px; }
        .member-number { font-size: 9pt; font-weight: bold; color: #818cf8; margin-top: 4px; }
        .qr { width: 45px; height: 45px; flex-shrink: 0; }
        .card-footer { display: flex; justify-content: space-between; margin-top: 10px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.1); }
        .valid-text { font-size: 6.5pt; color: #64748b; }
        .valid-date { font-size: 7.5pt; font-weight: bold; color: #f1f5f9; }

        .print-btn { text-align: center; margin-top: 20px; }
        .print-btn button { padding: 10px 30px; background: #6366f1; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; }
        @media print {
            body { background: white; padding: 0; }
            .print-btn { display: none; }
            .card-wrapper { gap: 10px; }
        }
    </style>
</head>
<body>
<div class="card-wrapper">
    <div class="member-card">
        <div class="card-header">
            <div>
                <div class="school-name">{{ \App\Models\Setting::get('school_name', 'Sekolah') }}</div>
                <div class="library-name">{{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</div>
            </div>
            <div style="font-size:6pt;color:#818cf8;font-weight:bold;text-transform:uppercase">Kartu Anggota</div>
        </div>
        <div class="card-body">
            @if($member->photo && file_exists(public_path('storage/'.$member->photo)))
                <img src="{{ asset('storage/'.$member->photo) }}" class="photo" alt="Foto">
            @else
                <div class="photo-placeholder">{{ strtoupper(substr($member->name,0,1)) }}</div>
            @endif
            <div class="info">
                <div class="member-name">{{ $member->name }}</div>
                <div class="member-detail">{{ $member->class }} | {{ $member->major }}</div>
                <div class="member-detail">NIS: {{ $member->nis ?? '-' }}</div>
                <div class="member-number">{{ $member->member_number }}</div>
            </div>
            @if($member->qr_code && file_exists(public_path('storage/'.$member->qr_code)))
                <img src="{{ asset('storage/'.$member->qr_code) }}" class="qr" alt="QR">
            @endif
        </div>
        <div class="card-footer">
            <div>
                <div class="valid-text">Berlaku hingga</div>
                <div class="valid-date">{{ $member->expired_at?->format('d M Y') ?? '-' }}</div>
            </div>
            <div style="text-align:right">
                <div class="valid-text">Terdaftar</div>
                <div class="valid-date">{{ $member->registered_at?->format('d M Y') }}</div>
            </div>
        </div>
    </div>

    <div class="print-btn">
        <button onclick="window.print()">🖨 Cetak Kartu Anggota</button>
    </div>
</div>
</body>
</html>
