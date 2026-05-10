<?php
namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::withCount('books')->paginate(20);
        return view('admin.publishers.index', compact('publishers'));
    }

    public function create()
    {
        return view('admin.publishers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
        ]);
        Publisher::create($request->only(['name', 'city', 'website']));
        return redirect()->route('admin.publishers.index')->with('success', 'Penerbit berhasil ditambahkan!');
    }

    public function edit(Publisher $publisher)
    {
        return view('admin.publishers.edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
        ]);
        $publisher->update($request->only(['name', 'city', 'website']));
        return redirect()->route('admin.publishers.index')->with('success', 'Penerbit berhasil diperbarui!');
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->books()->exists()) {
            return back()->with('error', 'Penerbit masih memiliki buku, tidak bisa dihapus!');
        }
        $publisher->delete();
        return redirect()->route('admin.publishers.index')->with('success', 'Penerbit berhasil dihapus!');
    }
}
