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

class FinesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private Collection $fines) {}

    public function title(): string
    {
        return 'Laporan Denda';
    }

    public function collection(): Collection
    {
        return $this->fines;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Anggota', 'Kelas', 'Hari Terlambat', 'Tarif/Hari', 'Total Denda', 'Status'];
    }

    public function map($row): array
    {
        $statusMap = ['paid' => 'Lunas', 'unpaid' => 'Belum Bayar', 'waived' => 'Dibebaskan'];
        return [
            $row->created_at->format('d/m/Y'),
            $row->member->name ?? '-',
            $row->member->class ?? '-',
            $row->late_days . ' hari',
            'Rp' . number_format($row->rate_per_day),
            'Rp' . number_format($row->amount),
            $statusMap[$row->status] ?? ucfirst($row->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1B4F8A']]],
        ];
    }
}
