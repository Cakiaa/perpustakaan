<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class OpacController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category'])->where('status', 'available');

        if ($request->search) {
            $q = $request->search;
            $query->where(fn ($sq) => $sq->where('title', 'like', "%$q%")
                ->orWhere('author', 'like', "%$q%")
                ->orWhere('isbn', 'like', "%$q%"));
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->orderByDesc('rating')->paginate(12)->withQueryString();
        $categories = Category::where('status', 'active')->withCount('books')->get();
        $featured = Book::where('status', 'available')->orderByDesc('rating')->take(6)->get();

        return view('opac.index', compact('books', 'categories', 'featured'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'shelf']);
        $related = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)->get();

        return view('opac.show', compact('book', 'related'));
    }
}
