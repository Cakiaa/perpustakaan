<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'shelf']);

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) => $sq->where('title', 'like', "%$q%")
                ->orWhere('author', 'like', "%$q%")
                ->orWhere('isbn', 'like', "%$q%")
                ->orWhere('code', 'like', "%$q%"));
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $books = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('status', 'active')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        $shelves = Shelf::where('status', 'active')->get();
        return view('admin.books.create', compact('categories', 'shelves'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'nullable|string|unique:books,isbn|max:20',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publish_year' => 'nullable|digits:4',
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'nullable|exists:shelves,id',
            'stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'language' => 'nullable|string|max:50',
            'pages' => 'nullable|integer|min:1',
            'cover' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable,damaged,lost',
        ]);

        $validated['code'] = Book::generateCode();
        $validated['available_stock'] = $validated['stock'];

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('books/covers', 'public');
        }

        $book = Book::create($validated);
        $this->generateQrCode($book);

        ActivityLog::record('create', "Buku '{$book->title}' ditambahkan", $book);

        return redirect()->route('admin.books.index')
            ->with('success', "Buku '{$book->title}' berhasil ditambahkan.");
    }

    public function show(Book $book)
    {
        $book->load(['category', 'shelf', 'borrowingDetails.borrowing.member']);
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::where('status', 'active')->get();
        $shelves = Shelf::where('status', 'active')->get();
        return view('admin.books.edit', compact('book', 'categories', 'shelves'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn' => "nullable|string|unique:books,isbn,{$book->id}|max:20",
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publish_year' => 'nullable|digits:4',
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'nullable|exists:shelves,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'language' => 'nullable|string|max:50',
            'pages' => 'nullable|integer|min:1',
            'cover' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable,damaged,lost',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) Storage::disk('public')->delete($book->cover);
            $validated['cover'] = $request->file('cover')->store('books/covers', 'public');
        }

        $old = $book->only(['title', 'stock', 'status']);
        $book->update($validated);

        if (!$book->qr_code) {
            $this->generateQrCode($book);
        }

        ActivityLog::record('update', "Buku '{$book->title}' diperbarui", $book, $old);

        return redirect()->route('admin.books.index')
            ->with('success', "Buku '{$book->title}' berhasil diperbarui.");
    }

    public function destroy(Book $book)
    {
        $title = $book->title;
        if ($book->cover) Storage::disk('public')->delete($book->cover);
        if ($book->qr_code) Storage::disk('public')->delete($book->qr_code);
        $book->delete();
        ActivityLog::record('delete', "Buku '{$title}' dihapus");

        return redirect()->route('admin.books.index')
            ->with('success', "Buku '{$title}' berhasil dihapus.");
    }

    private function generateQrCode(Book $book): void
    {
        $path = 'books/qrcodes/' . $book->code . '.svg';
        $svg = QrCode::format('svg')->size(200)->generate($book->code);
        Storage::disk('public')->put($path, $svg);
        $book->update(['qr_code' => $path]);
    }
}
