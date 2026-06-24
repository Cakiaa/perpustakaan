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

class BooksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private Collection $books) {}

    public function title(): string
    {
        return 'Laporan Buku';
    }

    public function collection(): Collection
    {
        return $this->books;
    }

    public function headings(): array
    {
        return ['Rank', 'Kode', 'Judul', 'Penulis', 'Kategori', 'Rak', 'Stok Total', 'Stok Tersedia', 'Total Dipinjam', 'Status'];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;
        $statusMap = ['available' => 'Tersedia', 'unavailable' => 'Tidak Tersedia', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
        return [
            $i,
            $row->code,
            $row->title,
            $row->author,
            $row->category?->name ?? '-',
            $row->shelf?->code ?? '-',
            $row->stock,
            $row->available_stock,
            $row->total_borrowed ?? 0,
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
