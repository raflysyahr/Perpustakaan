<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author', 'publisher', 'category'])->where('is_active', true);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhereHas('author', fn($a) => $a->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('publisher', fn($p) => $p->where('name', 'like', "%{$request->search}%"))
                  ->orWhere('isbn', 'like', "%{$request->search}%");
            });
        }
        if ($request->category) $query->where('category_id', $request->category);
        if ($request->author) $query->where('author_id', $request->author);
        if ($request->publisher) $query->where('publisher_id', $request->publisher);
        if ($request->available) $query->where('available_stock', '>', 0);
        if ($request->risk) $query->where('risk_level', $request->risk);

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();

        return view('books.index', compact('books', 'categories', 'authors', 'publishers'));
    }

    public function show(Book $book)
    {
        $book->load(['author', 'publisher', 'category']);
        $relatedBooks = Book::where('author_id', $book->author_id)
            ->where('id', '!=', $book->id)->take(4)->get();
        return view('books.show', compact('book', 'relatedBooks'));
    }

    // Admin methods
    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('admin.books.create', compact('authors', 'publishers', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'publish_year' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:1',
            'cover' => 'nullable|image|max:2048',
            'isbn' => 'nullable|max:20',
            'synopsis' => 'nullable|max:1000',
            'total_pages' => 'nullable|integer|min:1',
            'language' => 'nullable|max:50',
            'edition' => 'nullable|max:50',
            'weight' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'shelf_location' => 'nullable|max:20',
            'late_fee_per_day' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->except('cover');
        $data['slug'] = Str::slug($request->title) . '-' . time();
        $data['available_stock'] = $request->stock;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'publish_year' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:1',
            'cover' => 'nullable|image|max:2048',
            'isbn' => 'nullable|max:20',
            'synopsis' => 'nullable|max:1000',
            'total_pages' => 'nullable|integer|min:1',
            'language' => 'nullable|max:50',
            'edition' => 'nullable|max:50',
            'weight' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'shelf_location' => 'nullable|max:20',
            'late_fee_per_day' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->except(['cover', '_token', '_method']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);

        if ($request->hasFile('cover')) {
            if ($book->cover) Storage::disk('public')->delete($book->cover);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->whereIn('status', ['active', 'overdue'])->exists()) {
            return back()->with('error', 'Buku sedang dipinjam, tidak bisa dihapus!');
        }
        if ($book->cover) Storage::disk('public')->delete($book->cover);
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}