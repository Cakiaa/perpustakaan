<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) => $sq->where('name', 'like', "%$q%")
                ->orWhere('nis', 'like', "%$q%")
                ->orWhere('member_number', 'like', "%$q%")
                ->orWhere('class', 'like', "%$q%"));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->class) {
            $query->where('class', 'like', "%{$request->class}%");
        }

        $members = $query->latest()->paginate(15)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'nullable|string|unique:members,nis|max:20',
            'nisn' => 'nullable|string|unique:members,nisn|max:10',
            'name' => 'required|string|max:255',
            'class' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        $validated['member_number'] = Member::generateNumber();
        $validated['registered_at'] = today();
        $validityYears = (int) Setting::get('member_validity_years', 1);
        $validated['expired_at'] = today()->addYears($validityYears);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members/photos', 'public');
        }

        $member = Member::create($validated);
        $this->generateQrCode($member);

        ActivityLog::record('create', "Anggota '{$member->name}' didaftarkan", $member);

        return redirect()->route('admin.members.index')
            ->with('success', "Anggota '{$member->name}' berhasil didaftarkan.");
    }

    public function show(Member $member)
    {
        $member->load(['borrowings.details.book', 'fines']);
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nis' => "nullable|string|unique:members,nis,{$member->id}|max:20",
            'nisn' => "nullable|string|unique:members,nisn,{$member->id}|max:10",
            'name' => 'required|string|max:255',
            'class' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo) Storage::disk('public')->delete($member->photo);
            $validated['photo'] = $request->file('photo')->store('members/photos', 'public');
        }

        $old = $member->only(['name', 'status']);
        $member->update($validated);
        ActivityLog::record('update', "Anggota '{$member->name}' diperbarui", $member, $old);

        return redirect()->route('admin.members.index')
            ->with('success', "Data anggota berhasil diperbarui.");
    }

    public function destroy(Member $member)
    {
        if ($member->borrowings()->where('status', 'borrowed')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif.');
        }

        $name = $member->name;
        if ($member->photo) Storage::disk('public')->delete($member->photo);
        if ($member->qr_code) Storage::disk('public')->delete($member->qr_code);
        $member->delete();
        ActivityLog::record('delete', "Anggota '{$name}' dihapus");

        return redirect()->route('admin.members.index')
            ->with('success', "Anggota '{$name}' berhasil dihapus.");
    }

    public function card(Member $member)
    {
        return view('admin.members.card', compact('member'));
    }

    private function generateQrCode(Member $member): void
    {
        $path = 'members/qrcodes/' . $member->member_number . '.svg';
        $svg = QrCode::format('svg')->size(200)->generate($member->member_number);
        Storage::disk('public')->put($path, $svg);
        $member->update(['qr_code' => $path]);
    }
}
