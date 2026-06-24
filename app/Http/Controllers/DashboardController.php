<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use App\Models\Reservation;
use App\Models\ReturnBook;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::where('status', 'active')->count(),
            'total_borrowings' => Borrowing::count(),
            'total_returns' => ReturnBook::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue' => Borrowing::where('status', 'borrowed')->where('due_date', '<', today())->count(),
            'unpaid_fines' => Fine::where('status', 'unpaid')->sum('amount'),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
        ];

        // Buku terpopuler
        $popularBooks = Book::withCount(['borrowingDetails as borrow_count'])
            ->orderByDesc('borrow_count')
            ->take(5)
            ->get();

        // Peminjaman aktif terbaru
        $activeBorrowings = Borrowing::with(['member', 'details.book'])
            ->where('status', 'borrowed')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Notifikasi keterlambatan
        $overdueList = Borrowing::with(['member', 'details.book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', today())
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Grafik peminjaman bulanan (12 bulan terakhir)
        $chartData = $this->getMonthlyChart();

        return view('admin.dashboard', compact(
            'stats', 'popularBooks', 'activeBorrowings', 'overdueList', 'chartData'
        ));
    }

    private function getMonthlyChart(): array
    {
        $months = collect(range(11, 0))->map(fn ($i) => Carbon::now()->subMonths($i));

        $labels = $months->map(fn ($m) => $m->translatedFormat('M Y'))->toArray();

        $borrowings = $months->map(fn ($m) =>
            Borrowing::whereYear('borrow_date', $m->year)
                ->whereMonth('borrow_date', $m->month)
                ->count()
        )->toArray();

        $returns = $months->map(fn ($m) =>
            ReturnBook::whereYear('return_date', $m->year)
                ->whereMonth('return_date', $m->month)
                ->count()
        )->toArray();

        return compact('labels', 'borrowings', 'returns');
    }
}
