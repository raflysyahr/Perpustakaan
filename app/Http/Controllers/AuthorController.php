<?php
namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('books')->paginate(20);
        return view('admin.authors.index', compact('authors'));
    }

    public function create()
    {
        return view('admin.authors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'photo_url' => 'nullable|url',
        ]);

        $data = $request->only(['name', 'bio']);

        if ($request->filled('photo_url')) {
            $data['photo'] = $request->photo_url;
        } elseif ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        Author::create($data);
        return redirect()->route('admin.authors.index')->with('success', 'Penulis berhasil ditambahkan!');
    }

    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'photo_url' => 'nullable|url',
        ]);

        $data = $request->only(['name', 'bio']);

        if ($request->filled('photo_url')) {
            if ($author->photo && !str_starts_with($author->photo, 'http')) {
                Storage::disk('public')->delete($author->photo);
            }
            $data['photo'] = $request->photo_url;
        } elseif ($request->hasFile('photo')) {
            if ($author->photo && !str_starts_with($author->photo, 'http')) {
                Storage::disk('public')->delete($author->photo);
            }
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        $author->update($data);
        return redirect()->route('admin.authors.index')->with('success', 'Penulis berhasil diperbarui!');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return back()->with('error', 'Penulis masih memiliki buku, tidak bisa dihapus!');
        }
        if ($author->photo) {
            Storage::disk('public')->delete($author->photo);
        }
        $author->delete();
        return redirect()->route('admin.authors.index')->with('success', 'Penulis berhasil dihapus!');
    }
}