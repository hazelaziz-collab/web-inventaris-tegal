<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Daftar barang untuk pengguna biasa (hanya baca).
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'location_id', 'kondisi', 'status', 'sort', 'direction']);

        $items = Item::with(['category', 'location'])
            ->filter($filters)
            ->sort($filters['sort'] ?? null, $filters['direction'] ?? null)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();

        return view('items.index', compact('items', 'categories', 'locations', 'filters'));
    }

    /**
     * Detail barang untuk pengguna yang sudah login.
     */
    public function show(Item $item): View
    {
        $item->load(['category', 'location', 'supplier', 'creator', 'updater']);

        $movements = $item->movements()->with('user')->paginate(10);

        return view('items.show', compact('item', 'movements'));
    }
}
