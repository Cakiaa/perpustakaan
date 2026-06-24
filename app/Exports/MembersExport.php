<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private Collection $members) {}

    public function title(): string
    {
        return 'Laporan Anggota';
    }

    public function collection(): Collection
    {
        return $this->members->sortByDesc('total_borrowings')->values();
    }

    public function headings(): array
    {
        return ['Rank', 'No. Anggota', 'Nama', 'Kelas', 'Status', 'Total Pinjam', 'Denda Belum Bayar', 'Kadaluarsa'];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;
        $statusMap = ['active' => 'Aktif', 'inactive' => 'Tidak Aktif', 'graduated' => 'Lulus'];
        return [
            $i,
            $row->member_number,
            $row->name,
            $row->class ?? '-',
            $statusMap[$row->status] ?? ucfirst($row->status),
            $row->total_borrowings ?? 0,
            $row->fines->sum('amount') > 0 ? 'Rp' . number_format($row->fines->sum('amount')) : '-',
            $row->expired_at?->format('d/m/Y') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1B4F8A']]],
        ];
    }
}
