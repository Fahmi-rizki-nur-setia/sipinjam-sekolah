<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Location;
use App\Services\AuditAndNotificationService;
use Illuminate\Http\Request;

class CategoryLocationController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        $locations = Location::withCount('items')->get();
        return view('categories.index', compact('categories', 'locations'));
    }

    public function storeCategory(Request $request, AuditAndNotificationService $audit)
    {
        $data = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:10', 'unique:categories,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);
        Category::create($data);
        $audit->log('Master Data', 'Tambah Kategori', "Menambahkan kategori {$data['nama_kategori']}");
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);
        $category->update($data);
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh data barang.');
        }
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    public function storeLocation(Request $request, AuditAndNotificationService $audit)
    {
        $data = $request->validate([
            'kode_lokasi' => ['required', 'string', 'max:10', 'unique:locations,kode_lokasi'],
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'gedung_lantai' => ['nullable', 'string', 'max:100'],
            'penanggung_jawab' => ['nullable', 'string', 'max:100'],
        ]);
        Location::create($data);
        $audit->log('Master Data', 'Tambah Lokasi', "Menambahkan lokasi {$data['nama_lokasi']}");
        return back()->with('success', 'Lokasi penyimpanan berhasil ditambahkan.');
    }

    public function updateLocation(Request $request, Location $location)
    {
        $data = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'gedung_lantai' => ['nullable', 'string', 'max:100'],
            'penanggung_jawab' => ['nullable', 'string', 'max:100'],
        ]);
        $location->update($data);
        return back()->with('success', 'Lokasi diperbarui.');
    }

    public function destroyLocation(Location $location)
    {
        if ($location->items()->exists()) {
            return back()->with('error', 'Lokasi masih memiliki data barang.');
        }
        $location->delete();
        return back()->with('success', 'Lokasi dihapus.');
    }
}
