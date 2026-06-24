<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use Illuminate\Http\Request;

class ShelfController extends Controller
{
    public function index()
    {
        $shelves = Shelf::withCount('books')->latest()->paginate(15);
        return view('admin.shelves.index', compact('shelves'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:shelves,code',
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        Shelf::create($validated);
        return back()->with('success', 'Rak berhasil ditambahkan.');
    }

    public function update(Request $request, Shelf $shelf)
    {
        $validated = $request->validate([
            'code' => "required|string|max:20|unique:shelves,code,{$shelf->id}",
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $shelf->update($validated);
        return back()->with('success', 'Rak berhasil diperbarui.');
    }

    public function destroy(Shelf $shelf)
    {
        if ($shelf->books()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus rak yang masih berisi buku.');
        }
        $shelf->delete();
        return back()->with('success', 'Rak berhasil dihapus.');
    }
}
