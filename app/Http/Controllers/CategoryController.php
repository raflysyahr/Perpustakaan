<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100', 'color' => 'required|string']);
        Category::create([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'color' => $request->color,
            'description' => $request->description,
        ]);
        return redirect()->route('admin.categories.index')->with('success', msg('kategori_berhasil_ditambahkan'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $category->update($request->only(['name', 'color', 'description']));
        return redirect()->route('admin.categories.index')->with('success', msg('kategori_berhasil_diperbarui'));
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return back()->with('error', msg('kategori_masih_punya_buku'));
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', msg('kategori_berhasil_dihapus'));
    }
}