<?php

namespace App\Exports;

use App\Models\Borrowing;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BorrowingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private Collection $borrowings) {}

    public function title(): string
    {
        return 'Laporan Peminjaman';
    }

    public function collection(): Collection
    {
        return $this->borrowings;
    }

    public function headings(): array
    {
        return ['No. Pinjam', 'Anggota', 'Kelas', 'Buku', 'Tgl Pinjam', 'Jatuh Tempo', 'Tgl Kembali', 'Status'];
    }

    public function map($row): array
    {
        $statusMap = ['borrowed' => 'Dipinjam', 'returned' => 'Dikembalikan', 'overdue' => 'Terlambat'];
        return [
            $row->borrow_number,
            $row->member->name ?? '-',
            $row->member->class ?? '-',
            $row->details->first()?->book?->title ?? '-',
            $row->borrow_date?->format('d/m/Y'),
            $row->due_date?->format('d/m/Y'),
            $row->return_date?->format('d/m/Y') ?? '-',
            $statusMap[$row->status] ?? ucfirst($row->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1B4F8A']], 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]],
        ];
    }
}
