<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // =============================
    // LIST KATEGORI
    // =============================
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    }

    // =============================
    // FORM TAMBAH
    // =============================
    public function create()
    {
        return view('admin.categories.create');
    }

    // =============================
    // SIMPAN
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ], [
            'name.unique' => 'Nama kategori sudah digunakan'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    // =============================
    // FORM EDIT
    // =============================
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // =============================
    // UPDATE
    // =============================
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    // =============================
    // HAPUS
    // =============================
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk');
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
