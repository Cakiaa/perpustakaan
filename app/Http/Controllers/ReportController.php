<?php

namespace App\Http\Controllers;

use App\Exports\BooksExport;
use App\Exports\BorrowingsExport;
use App\Exports\FinesExport;
use App\Exports\MembersExport;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function borrowings(Request $request)
    {
        $query = Borrowing::with(['member', 'details.book', 'user']);
        $query = $this->applyDateFilter($query, $request, 'borrow_date');

        if ($request->status) $query->where('status', $request->status);

        $borrowings = $query->latest('borrow_date')->get();

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf.borrowings', compact('borrowings'))
                ->setPaper('A4', 'landscape');
            return $pdf->download('laporan-peminjaman-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->export === 'excel') {
            return Excel::download(
                new BorrowingsExport($borrowings),
                'laporan-peminjaman-' . now()->format('Ymd') . '.xlsx'
            );
        }

        return view('admin.reports.borrowings', compact('borrowings', 'request'));
    }

    public function books(Request $request)
    {
        $books = Book::with(['category', 'shelf'])
            ->withCount(['borrowingDetails as total_borrowed'])
            ->orderByDesc('total_borrowed')
            ->get();

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf.books', compact('books'));
            return $pdf->download('laporan-buku-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->export === 'excel') {
            return Excel::download(
                new BooksExport($books),
                'laporan-buku-' . now()->format('Ymd') . '.xlsx'
            );
        }

        return view('admin.reports.books', compact('books'));
    }

    public function members(Request $request)
    {
        $members = Member::withCount(['borrowings as total_borrowings'])
            ->with(['fines' => fn ($q) => $q->where('status', 'unpaid')])
            ->get();

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf.members', compact('members'));
            return $pdf->download('laporan-anggota-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->export === 'excel') {
            return Excel::download(
                new MembersExport($members),
                'laporan-anggota-' . now()->format('Ymd') . '.xlsx'
            );
        }

        return view('admin.reports.members', compact('members'));
    }

    public function fines(Request $request)
    {
        $query = Fine::with(['member', 'return.borrowing']);
        $query = $this->applyDateFilter($query, $request, 'created_at');
        if ($request->status) $query->where('status', $request->status);

        $fines = $query->latest()->get();
        $totalUnpaid = $fines->where('status', 'unpaid')->sum('amount');
        $totalPaid = $fines->where('status', 'paid')->sum('amount');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf.fines', compact('fines', 'totalUnpaid', 'totalPaid'));
            return $pdf->download('laporan-denda-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->export === 'excel') {
            return Excel::download(
                new FinesExport($fines),
                'laporan-denda-' . now()->format('Ymd') . '.xlsx'
            );
        }

        return view('admin.reports.fines', compact('fines', 'totalUnpaid', 'totalPaid'));
    }

    private function applyDateFilter($query, Request $request, string $column)
    {
        $period = $request->period ?? 'monthly';
        $now = now();

        return match($period) {
            'daily' => $query->whereDate($column, $now),
            'weekly' => $query->whereBetween($column, [$now->startOfWeek(), $now->copy()->endOfWeek()]),
            'monthly' => $query->whereYear($column, $now->year)->whereMonth($column, $now->month),
            'yearly' => $query->whereYear($column, $now->year),
            'custom' => $query->when($request->date_from, fn ($q) => $q->whereDate($column, '>=', $request->date_from))
                              ->when($request->date_to, fn ($q) => $q->whereDate($column, '<=', $request->date_to)),
            default => $query,
        };
    }
}
