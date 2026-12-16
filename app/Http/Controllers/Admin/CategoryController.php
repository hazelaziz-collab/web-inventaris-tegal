<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('items')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Category::create($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori "'.$data['nama'].'" berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->items()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori "'.$category->nama.'" masih memiliki barang, termasuk barang di sampah. Pindahkan atau hapus permanen barang terlebih dahulu.');
        }

        $category->delete();

        return back()->with('success', 'Kategori "'.$category->nama.'" berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kode' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:categories,kode'.($category ? ','.$category->id : '')],
            'ikon' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [], [
            'nama' => 'nama kategori',
            'kode' => 'kode kategori',
            'ikon' => 'ikon',
        ]);

        $data['kode'] = Str::upper($data['kode']);
        $data['ikon'] = $data['ikon'] ?: 'bi-box-seam';

        return $data;
    }
}
