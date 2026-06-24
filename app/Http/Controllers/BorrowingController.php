<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'details.book', 'user']);

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) =>
                $sq->where('borrow_number', 'like', "%$q%")
                    ->orWhereHas('member', fn ($mq) => $mq->where('name', 'like', "%$q%")
                        ->orWhere('member_number', 'like', "%$q%"))
            );
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('borrow_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('borrow_date', '<=', $request->date_to);
        }

        // Update overdue status
        Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', today())
            ->update(['status' => 'overdue']);

        $borrowings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $maxDays = (int) Setting::get('max_borrow_days', 7);
        $maxBooks = (int) Setting::get('max_borrow_books', 3);
        return view('admin.borrowings.create', compact('maxDays', 'maxBooks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after:borrow_date',
            'notes' => 'nullable|string',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $maxBooks = (int) Setting::get('max_borrow_books', 3);

        if ($member->status !== 'active') {
            return back()->with('error', 'Anggota tidak aktif.')->withInput();
        }

        $activeBorrows = $member->borrowings()->whereIn('status', ['borrowed', 'overdue'])->count();
        if ($activeBorrows + count($validated['book_ids']) > $maxBooks) {
            return back()->with('error', "Anggota hanya boleh meminjam maksimal {$maxBooks} buku.")->withInput();
        }

        foreach ($validated['book_ids'] as $bookId) {
            $book = Book::findOrFail($bookId);
            if ($book->available_stock < 1) {
                return back()->with('error', "Buku '{$book->title}' tidak tersedia.")->withInput();
            }
        }

        DB::beginTransaction();
        try {
            $borrowing = Borrowing::create([
                'borrow_number' => Borrowing::generateNumber(),
                'member_id' => $validated['member_id'],
                'user_id' => auth()->id(),
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'borrowed',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['book_ids'] as $bookId) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id' => $bookId,
                    'status' => 'borrowed',
                ]);
                Book::find($bookId)->decrement('available_stock');
            }

            DB::commit();
            ActivityLog::record('create', "Peminjaman {$borrowing->borrow_number} dibuat", $borrowing);

            return redirect()->route('admin.borrowings.show', $borrowing)
                ->with('success', "Peminjaman {$borrowing->borrow_number} berhasil dibuat.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat peminjaman: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'details.book', 'user', 'return.fine']);
        return view('admin.borrowings.show', compact('borrowing'));
    }

    public function searchMember(Request $request)
    {
        $q = $request->q;
        $members = Member::where('status', 'active')
            ->where(fn ($query) => $query->where('name', 'like', "%$q%")
                ->orWhere('member_number', 'like', "%$q%")
                ->orWhere('nis', 'like', "%$q%"))
            ->take(10)->get(['id', 'name', 'member_number', 'class', 'nis']);

        return response()->json($members);
    }

    public function searchBook(Request $request)
    {
        $q = $request->q;
        $books = Book::where('available_stock', '>', 0)
            ->where('status', 'available')
            ->where(fn ($query) => $query->where('title', 'like', "%$q%")
                ->orWhere('code', 'like', "%$q%")
                ->orWhere('isbn', 'like', "%$q%"))
            ->take(10)->get(['id', 'title', 'author', 'code', 'available_stock']);

        return response()->json($books);
    }
}
