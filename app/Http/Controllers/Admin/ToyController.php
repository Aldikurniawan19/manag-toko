<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class ToyController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // Menggunakan Facade Auth untuk menghindari error di IDE
            if (!Auth::check() || !Auth::user()->is_admin) {
                return redirect()->route('landing')->with('error', 'Akses ditolak.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $toys = Toy::with('category')->latest()->get();
        return view('admin.toys.index', compact('toys'));
    }

    // ... (method lainnya: create, store, edit, update, destroy tetap sama)
}