<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->is_admin) {
            // Admin ke daftar produk admin
            return redirect()->route('admin.toys.index');
        }

        // Pelanggan diarahkan kembali ke halaman landing
        return redirect()->route('landing');
    }
}