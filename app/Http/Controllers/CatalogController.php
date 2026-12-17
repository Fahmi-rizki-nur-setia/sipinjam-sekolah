<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'location']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama_barang', 'like', "%{$s}%")
                ->orWhere('kode_inventaris', 'like', "%{$s}%")
                ->orWhere('merek', 'like', "%{$s}%"));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi_umum', $request->kondisi);
        }

        $items = $query->orderBy('nama_barang')->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();
        $locations = Location::orderBy('nama_lokasi')->get();

        return view('catalog.index', compact('items', 'categories', 'locations'));
    }

    public function show(Item $item)
    {
        $item->load(['category', 'location', 'stockMovements.user']);
        return view('catalog.show', compact('item'));
    }
}
