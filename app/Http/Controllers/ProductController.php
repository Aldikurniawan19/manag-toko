<?php

namespace App\Http\Controllers;

use App\Models\Toy;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan Katalog Pelanggan dengan Fitur Search dan Filter.
     */
    public function index(Request $request)
    {
        // 1. Tangkap input dari form pencarian dan filter
        $search = $request->input('search');
        $categoryFilter = $request->input('category');

        // 2. Mulai Query dengan Eager Loading untuk efisiensi database
        $query = Toy::with('category');

        // 3. Logika Pencarian Nama (jika ada input search)
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // 4. Logika Filter Kategori (jika ada kategori yang dipilih)
        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        // 5. Eksekusi query dengan urutan terbaru di atas
        $toys = $query->latest()->get();

        // 6. Ambil semua kategori untuk ditampilkan di dropdown filter
        $categories = Category::all();

        // 7. Kirim data ke view customer/index.blade.php
        return view('customer.index', compact('toys', 'categories'));
    }

    /**
     * Menampilkan Halaman Detail Produk.
     */
    public function show(Toy $toy)
    {
        // Memastikan relasi kategori ikut terbawa
        $toy->load('category');

        return view('customer.show', compact('toy'));
    }
    public function landing()
{
    // Mengambil 3 atau 4 produk terbaru untuk ditampilkan di landing page
    $featuredToys = Toy::with('category')->latest()->take(4)->get();
    return view('landing', compact('featuredToys'));
}
}