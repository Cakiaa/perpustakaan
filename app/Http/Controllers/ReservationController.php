<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Member;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['member', 'book', 'user']);

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) =>
                $sq->where('reservation_number', 'like', "%$q%")
                    ->orWhereHas('member', fn ($mq) => $mq->where('name', 'like', "%$q%"))
                    ->orWhereHas('book', fn ($bq) => $bq->where('title', 'like', "%$q%"))
            );
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('admin.reservations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'notes' => 'nullable|string',
        ]);

        $days = (int) Setting::get('reservation_days', 3);

        $reservation = Reservation::create([
            'reservation_number' => Reservation::generateNumber(),
            'member_id' => $validated['member_id'],
            'book_id' => $validated['book_id'],
            'reservation_date' => today(),
            'expired_date' => today()->addDays($days),
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::record('create', "Reservasi {$reservation->reservation_number} dibuat", $reservation);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['member', 'book.category', 'user']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function approve(Reservation $reservation)
    {
        $reservation->update([
            'status' => 'approved',
            'user_id' => auth()->id(),
        ]);

        ActivityLog::record('update', "Reservasi {$reservation->reservation_number} disetujui", $reservation);

        return back()->with('success', 'Reservasi berhasil disetujui.');
    }

    public function reject(Request $request, Reservation $reservation)
    {
        $request->validate(['rejection_reason' => 'required|string']);

        $reservation->update([
            'status' => 'rejected',
            'user_id' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        ActivityLog::record('update', "Reservasi {$reservation->reservation_number} ditolak", $reservation);

        return back()->with('success', 'Reservasi telah ditolak.');
    }

    public function cancel(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']);
        ActivityLog::record('update', "Reservasi {$reservation->reservation_number} dibatalkan", $reservation);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
