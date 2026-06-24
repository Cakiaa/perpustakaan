<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Fine;
use App\Models\ReturnBook;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnBook::with(['borrowing.member', 'user', 'fine']);

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) =>
                $sq->where('return_number', 'like', "%$q%")
                    ->orWhereHas('borrowing.member', fn ($mq) => $mq->where('name', 'like', "%$q%"))
            );
        }

        if ($request->date_from) {
            $query->whereDate('return_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('return_date', '<=', $request->date_to);
        }

        $returns = $query->latest()->paginate(15)->withQueryString();

        return view('admin.returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $borrowing = null;
        if ($request->borrowing_id) {
            $borrowing = Borrowing::with(['member', 'details.book'])
                ->whereIn('status', ['borrowed', 'overdue'])
                ->find($request->borrowing_id);
        }

        $finePerDay = (float) Setting::get('fine_per_day', 1000);
        return view('admin.returns.create', compact('borrowing', 'finePerDay'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'return_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $borrowing = Borrowing::with('details.book')
            ->whereIn('status', ['borrowed', 'overdue'])
            ->findOrFail($validated['borrowing_id']);

        $returnDate = \Carbon\Carbon::parse($validated['return_date']);
        $lateDays = max(0, $returnDate->diffInDays($borrowing->due_date, false) * -1);
        $finePerDay = (float) Setting::get('fine_per_day', 1000);
        $fineAmount = $lateDays * $finePerDay;

        DB::beginTransaction();
        try {
            $return = ReturnBook::create([
                'return_number' => ReturnBook::generateNumber(),
                'borrowing_id' => $borrowing->id,
                'user_id' => auth()->id(),
                'return_date' => $returnDate,
                'late_days' => $lateDays,
                'fine_amount' => $fineAmount,
                'fine_status' => $fineAmount > 0 ? 'unpaid' : 'paid',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create fine record if any
            if ($fineAmount > 0) {
                Fine::create([
                    'return_id' => $return->id,
                    'member_id' => $borrowing->member_id,
                    'amount' => $fineAmount,
                    'late_days' => $lateDays,
                    'rate_per_day' => $finePerDay,
                    'status' => 'unpaid',
                ]);
            }

            // Update borrowing details and return books to stock
            foreach ($borrowing->details as $detail) {
                $detail->update(['status' => 'returned']);
                $detail->book->increment('available_stock');
            }

            $borrowing->update([
                'status' => 'returned',
                'return_date' => $returnDate,
            ]);

            DB::commit();
            ActivityLog::record('create', "Pengembalian {$return->return_number} diproses", $return);

            return redirect()->route('admin.returns.show', $return)
                ->with('success', "Pengembalian berhasil diproses." . ($fineAmount > 0 ? " Denda: Rp " . number_format($fineAmount) : ""));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage())->withInput();
        }
    }

    public function show(ReturnBook $return)
    {
        $return->load(['borrowing.member', 'borrowing.details.book', 'user', 'fine']);
        return view('admin.returns.show', compact('return'));
    }

    public function searchBorrowing(Request $request)
    {
        $q = $request->q;
        $borrowings = Borrowing::with('member')
            ->whereIn('status', ['borrowed', 'overdue'])
            ->where(fn ($query) => $query->where('borrow_number', 'like', "%$q%")
                ->orWhereHas('member', fn ($mq) => $mq->where('name', 'like', "%$q%")
                    ->orWhere('member_number', 'like', "%$q%")))
            ->take(10)->get();

        return response()->json($borrowings->map(fn ($b) => [
            'id' => $b->id,
            'borrow_number' => $b->borrow_number,
            'member_name' => $b->member->name,
            'due_date' => $b->due_date->format('d/m/Y'),
            'status' => $b->status,
        ]));
    }

    public function payFine(Request $request, Fine $fine)
    {
        $request->validate(['notes' => 'nullable|string']);

        $fine->update([
            'status' => 'paid',
            'paid_at' => now(),
            'paid_by' => auth()->id(),
            'notes' => $request->notes,
        ]);

        $fine->return->update(['fine_status' => 'paid']);
        ActivityLog::record('update', "Denda anggota {$fine->member->name} dibayar", $fine);

        return back()->with('success', 'Denda berhasil dibayar.');
    }

    public function waiveFine(Request $request, Fine $fine)
    {
        $fine->update([
            'status' => 'waived',
            'paid_at' => now(),
            'paid_by' => auth()->id(),
            'notes' => 'Dibebaskan: ' . $request->notes,
        ]);

        $fine->return->update(['fine_status' => 'waived']);
        ActivityLog::record('update', "Denda anggota {$fine->member->name} dibebaskan", $fine);

        return back()->with('success', 'Denda berhasil dibebaskan.');
    }
}
